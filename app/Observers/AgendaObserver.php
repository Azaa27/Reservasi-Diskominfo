<?php

namespace App\Observers;

use App\Models\Agenda;
use App\Models\Pegawai;
use App\Models\WhatsappSession;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AgendaObserver
{
    public function created(Agenda $agenda): void
    {
        $tanggalFormatted = Carbon::parse($agenda->start_date)->format('d M Y H:i');

        // Tentukan penerima utama dan daftar pegawai yang bisa ditugaskan
        if (strtolower($agenda->bidang) === 'sekretariat') {
            $penerima = Pegawai::where('is_kepala_dinas', true)->first();
            $candidates = Pegawai::where('is_kepala_bidang', true)->get();
        } else {
            $penerima = Pegawai::where('bidang', $agenda->bidang)
                ->where('is_kepala_bidang', true)
                ->first();

            $candidates = Pegawai::where('bidang', $agenda->bidang)
                ->where('id', '!=', $penerima?->id)
                ->get();
        }

        if (!$penerima || !$penerima->no_whatsapp) {
            Log::warning('❗ Tidak ditemukan penerima WA agenda', ['agenda_id' => $agenda->id]);
            return;
        }

        $message = $this->buildAgendaMessage($agenda, $tanggalFormatted, $candidates);

        // Simpan sesi untuk tracking pemilihan
        if ($candidates->isNotEmpty()) {
            WhatsappSession::updateOrCreate(
                ['wa_number' => $penerima->no_whatsapp],
                [
                    'agenda_id' => $agenda->id,
                    'last_interaction' => now(),
                    'data' => json_encode(['pegawai_ids' => $candidates->pluck('id')->toArray()])
                ]
            );
        }

        $this->sendWhatsappMessage($penerima->no_whatsapp, $message);
    }

    private function buildAgendaMessage(Agenda $agenda, string $tanggalFormatted, $candidates): string
{
    $message = "*📌 Agenda Baru: {$agenda->title}*\n";
    $message .= "🗓 Tanggal: {$tanggalFormatted}\n";
    $message .= "📍 Lokasi: {$agenda->lokasi}\n";
    $message .= "📝 Deskripsi: " . ($agenda->deskripsi ?? '-') . "\n\n";

    if ($candidates->isEmpty()) {
        $message .= "❗ Tidak ada pegawai yang bisa ditugaskan.";
    } else {
        $message .= "Balas *Ya* jika Anda ingin menugaskan pegawai ke agenda ini.";
    }

    return $message;
}

    private function sendWhatsappMessage(string $number, string $message): void
    {
        $formatted = '62' . ltrim($number, '0') . '@c.us';
        Log::info("📤 Mengirim WA ke {$formatted}");

        $response = Http::post('http://localhost:3000/send-message', [
            'to' => $formatted,
            'message' => $message,
        ]);

        Log::info("📥 Respon pengiriman WA", ['body' => $response->body()]);
    }
}
