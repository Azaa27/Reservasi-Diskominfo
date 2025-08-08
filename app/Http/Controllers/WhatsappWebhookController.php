<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Pegawai;
use App\Models\WhatsappSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappWebhookController extends Controller
{
    public function handle(Request $request)
{
    $from = $this->normalizePhone($request->input('from'));
    $body = strtoupper(trim($request->input('body')));

    Log::info('📩 Incoming WhatsApp message', ['from' => $from, 'body' => $body]);

    $pengirim = Pegawai::where('no_whatsapp', $from)->first();
    if (!$pengirim) return response('Unauthorized', 403);

    $agenda = $this->getActiveSessionAgenda($from);

    if ($body === 'YA') {
        if (!$agenda) {
            return $this->sendMessage($from, '⚠️ Tidak ada agenda aktif. Kirim *YA* hanya setelah menerima penugasan.');
        }
        return $this->showDelegationOptions($from, $pengirim, $agenda);
    }

    if (preg_match('/^\d+(,\d+)*$/', $body)) {
        if (!$agenda) {
            return $this->sendMessage($from, '⚠️ Sesi kadaluarsa atau tidak valid. Kirim *YA* kembali.');
        }
        return $this->processDelegationSelection($from, $pengirim, $agenda, $body);
    }

    return $this->sendMessage($from, 'Balasan tidak dikenali. Kirim *YA* untuk menugaskan pegawai.');
}

    private function showDelegationOptions(string $from, Pegawai $pengirim, Agenda $agenda)
    {
        $candidates = $this->getAllCandidates($pengirim);
        if ($candidates->isEmpty()) {
            return $this->sendMessage($from, '❗ Tidak ada pegawai yang dapat ditugaskan.');
        }

        $message = "*📌 {$agenda->title}*\n";
        $message .= "Pilih pegawai yang ingin ditugaskan (balas angka, pisahkan dengan koma):\n\n";

        foreach ($candidates as $i => $pegawai) {
            $unavailable = $this->isAvailableForAgenda($pegawai, $agenda) ? '' : ' ❌ sudah ditugaskan';
            $message .= ($i + 1) . ". {$pegawai->nama}{$unavailable}\n";
        }

        // Simpan sesi
        WhatsappSession::updateOrCreate(
            ['wa_number' => $from],
            ['agenda_id' => $agenda->id, 'last_interaction' => now()]
        );

        return $this->sendMessage($from, $message);
    }

    private function processDelegationSelection(string $from, Pegawai $pengirim, Agenda $agenda, string $body)
{
    $session = WhatsappSession::where('wa_number', $from)->first();
    if (!$this->isValidSession($session, $agenda->id)) {
        return $this->sendMessage($from, '⚠️ Sesi kadaluarsa atau tidak valid. Kirim *YA* kembali.');
    }

    $indexes = collect(explode(',', $body))->map(fn($i) => (int)$i - 1);
    $candidates = $this->getAllCandidates($pengirim);

    $berhasil = collect();
    $gagal = collect();

    foreach ($indexes as $i) {
        if (!isset($candidates[$i])) {
            $gagal->push(['nomor' => $i + 1, 'alasan' => 'Nomor tidak valid']);
            continue;
        }

        $pegawai = $candidates[$i];

        if (!$this->isAvailableForAgenda($pegawai, $agenda)) {
            $gagal->push(['nomor' => $i + 1, 'alasan' => "{$pegawai->nama} sudah ditugaskan"]);
            continue;
        }

        if ($pegawai->is_kepala_bidang) {
            // Kabid hanya dikirim prompt untuk menugaskan staf, tanpa ditugaskan langsung
            $this->promptKabidDelegation($pegawai, $agenda, $pengirim);
            $berhasil->push($pegawai); // tetap ditampilkan sebagai "berhasil diproses"
        } else {
            // Pegawai langsung ditugaskan dan diberi notifikasi
            $this->assignPegawaiToAgenda($agenda, $pegawai, $pengirim);
            $berhasil->push($pegawai);
        }
    }

    $session->delete();
    return $this->sendMessage($from, $this->formatResultMessage($berhasil, $gagal));
}


private function promptKabidDelegation(Pegawai $kabid, Agenda $agenda, Pegawai $dari)
{
    $this->sendMessage($kabid->no_whatsapp, <<<EOT
✅ Anda ditugaskan oleh {$dari->nama} untuk agenda: *{$agenda->title}*

Balas *YA* untuk menugaskan pegawai di bidang Anda.
EOT
    );

    WhatsappSession::updateOrCreate(
        ['wa_number' => $kabid->no_whatsapp],
        ['agenda_id' => $agenda->id, 'last_interaction' => now()]
    );
}

    private function getAllCandidates(Pegawai $pengirim)
    {
        return $pengirim->is_kepala_dinas
            ? Pegawai::where('is_kepala_bidang', true)->get()->values()
            : Pegawai::where('bidang', $pengirim->bidang)
                ->where('id', '!=', $pengirim->id)
                ->get()->values();
    }
private function sendExpiredMessage(string $to)
{
    return $this->sendMessage($to, '⚠️ Sesi Anda telah kedaluwarsa. Kirim *YA* untuk memulai ulang proses penugasan.');
}
private function isValidSession($session, int $agendaId): bool
    {
        return $session &&
            $session->agenda_id === $agendaId &&
            now()->diffInMinutes($session->updated_at) <= 5;
    }
    private function assignPegawaiToAgenda(Agenda $agenda, Pegawai $pegawai, Pegawai $pengirim)
    {
        $agenda->pegawai()->syncWithoutDetaching([
            $pegawai->id => ['ditugaskan_oleh' => $pengirim->id],
        ]);

        $this->sendMessage($pegawai->no_whatsapp, $this->formatTaskMessage($agenda));
    }

    private function isAvailableForAgenda(Pegawai $pegawai, Agenda $agenda): bool
    {
        return !$pegawai->agendas()->whereDate('start_date', $agenda->start_date)->exists();
    }

    private function sendMessage(string $to, string $message)
    {
        $toFormatted = '62' . ltrim($to, '0') . '@c.us';
        Log::info('📤 Sending WhatsApp message', ['to' => $toFormatted, 'message' => $message]);

        $response = Http::post('http://localhost:3000/send-message', [
            'to' => $toFormatted,
            'message' => $message,
        ]);

        Log::info('📥 Venom Response', ['response' => $response->body()]);
        return response()->json(['status' => 'sent']);
    }

    private function normalizePhone(string $number): string
    {
        return preg_replace('/^\+?62/', '0', preg_replace('/@c\.us$/', '', $number));
    }

    private function getActiveSessionAgenda(string $waNumber): ?Agenda
{
    $session = WhatsappSession::where('wa_number', $waNumber)->first();

    if (!$session || now()->diffInMinutes($session->updated_at) > 10) {
        return null;
    }

    return Agenda::find($session->agenda_id);
}

    private function formatTaskMessage(Agenda $agenda): string
    {
        return <<<EOT
✅ Anda ditugaskan untuk:
📌 {$agenda->title}
🗓 {$agenda->start_date->format('d M Y H:i')}
📍 {$agenda->lokasi}

Deskripsi:
{$agenda->deskripsi}
EOT;
    }

    private function formatResultMessage($berhasil, $gagal): string
    {
        $message = '';

        if ($berhasil->isNotEmpty()) {
            $message .= "✅ *Berhasil ditugaskan:*\n";
            foreach ($berhasil as $p) {
                $message .= "- {$p->nama}\n";
            }
        }

        if ($gagal->isNotEmpty()) {
            $message .= "\n⚠️ *Tidak ditugaskan:*\n";
            foreach ($gagal as $item) {
                $message .= "- #{$item['nomor']}: {$item['alasan']}\n";
            }
        }

        return $message ?: 'Tidak ada pegawai yang berhasil ditugaskan.';
    }
}
