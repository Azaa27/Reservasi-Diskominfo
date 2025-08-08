<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Agenda;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SendTodayAgendaToGroup extends Command
{
    protected $signature = 'whatsapp:send-today-agenda';
    protected $description = 'Kirim daftar agenda hari ini ke group WhatsApp';

    // ID group WhatsApp kamu
    protected $groupId = '120363401389567152@g.us';

    public function handle()
    {
        $today = Carbon::today();

        // Ambil agenda yang start_date-nya hari ini (pada hari yang sama)
        $agendas = Agenda::whereDate('start_date', $today)->get();

        if ($agendas->isEmpty()) {
            Log::info('Tidak ada agenda hari ini untuk dikirim ke group.');
            return 0; // Berhenti, tidak ada agenda hari ini
        }

        // Format pesan
        $pesan = "*Daftar Agenda Hari Ini (" . $today->format('d M Y') . ")*\n\n";

        foreach ($agendas as $i => $agenda) {
            $tanggal = Carbon::parse($agenda->start_date)->format('H:i');
            $pesan .= ($i + 1) . ". *" . $agenda->title . "*\n";
            $pesan .= "⏰ Jam: $tanggal\n";
            $pesan .= "📍 Lokasi: " . $agenda->lokasi . "\n";
            $pesan .= "📝 " . ($agenda->deskripsi ?? '-') . "\n\n";
        }

        // Kirim ke group
        $response = Http::post('http://localhost:3000/send-message', [
            'to' => $this->groupId,
            'message' => $pesan,
        ]);

        Log::info('Mengirim agenda ke group WhatsApp', [
            'group' => $this->groupId,
            'response' => $response->body(),
        ]);

        return 0;
    }
}
