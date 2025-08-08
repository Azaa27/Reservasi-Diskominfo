<?php

namespace App\Listeners;

use Illuminate\Database\Events\ModelSaved;
use App\Models\Agenda;
use Illuminate\Support\Facades\Http;

class KirimNotifikasiAgenda
{
    public function handle(ModelSaved $event): void
    {
        $model = $event->model;

        if (!($model instanceof Agenda)) {
            return;
        }

        $agenda = $model;

        // Format tanggal
        $tanggal = \Carbon\Carbon::parse($agenda->start_date)->format('d M Y H:i');

        // Ambil pegawai terkait
        foreach ($agenda->pegawai as $pegawai) {
            if ($pegawai->no_whatsapp) {
                $pesan = "*Agenda Baru: {$agenda->title}*\n";
                $pesan .= "📅 Tanggal: {$tanggal}\n";
                $pesan .= "📍 Lokasi: {$agenda->lokasi}\n";
                $pesan .= "📝 Deskripsi: " . ($agenda->deskripsi ?? '-') . "\n";

                Http::post('http://localhost:3000/send-message', [
                    'to' => '62' . ltrim($pegawai->no_whatsapp, '0') . '@c.us',
                    'message' => $pesan,
                ]);
            }
        }
    }
}

