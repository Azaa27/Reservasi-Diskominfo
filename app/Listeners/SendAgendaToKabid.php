<?php

namespace App\Listeners;

use App\Events\AgendaCreated;
use App\Models\Pegawai;
use App\Models\WhatsappSession;

class SendAgendaToKabid
{
    public function handle(AgendaCreated $event): void
    {
        $agenda = $event->agenda;

        // Ambil kepala bidang berdasarkan bidang agenda
        $kabid = Pegawai::where('jabatan', 'like', 'Kepala Bidang%')
                        ->where('bidang', $agenda->bidang)
                        ->first();

        if (!$kabid || !$kabid->no_whatsapp) return;

        // Buat/Perbarui sesi WA agar ketika Kabid mengetik "TUGASKAN", akan merespons
        WhatsappSession::updateOrCreate(
            ['wa_number' => '62' . ltrim($kabid->no_whatsapp, '0') . '@c.us'],
            ['agenda_id' => $agenda->id, 'last_interaction' => now()]
        );

        // Tidak perlu langsung kirim daftar pegawai.
        // Pesan akan dikirim saat user balas "TUGASKAN"
    }
}
