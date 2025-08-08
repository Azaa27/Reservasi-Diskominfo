<?php

namespace Database\Seeders;

use App\Models\Agenda;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class AgendaSeeder extends Seeder
{
    public function run(): void
    {
        $agendas = [
            [
                'title' => 'Rapat Koordinasi',
                'description' => 'Rapat koordinasi bulanan untuk mengevaluasi program kerja',
                'start_date' => Carbon::parse('2025-07-15 09:00:00'),
                'end_date' => Carbon::parse('2025-07-15 11:00:00'),
                'location' => 'Ruang Rapat Utama',
            ],
            [
                'title' => 'Pelatihan Staff',
                'description' => 'Pelatihan penggunaan aplikasi baru untuk staff',
                'start_date' => Carbon::parse('2025-07-16 13:30:00'),
                'end_date' => Carbon::parse('2025-07-16 16:30:00'),
                'location' => 'Ruang Pelatihan',
            ],
            [
                'title' => 'Sosialisasi Aplikasi',
                'description' => 'Sosialisasi aplikasi sistem informasi terbaru',
                'start_date' => Carbon::parse('2025-07-18 10:15:00'),
                'end_date' => Carbon::parse('2025-07-18 12:00:00'),
                'location' => 'Aula Utama',
            ],
            [
                'title' => 'Apel Pagi',
                'description' => 'Apel pagi rutin pegawai',
                'start_date' => Carbon::parse('2025-07-20 08:30:00'),
                'end_date' => Carbon::parse('2025-07-20 09:00:00'),
                'location' => 'Lapangan Upacara',
            ],
            [
                'title' => 'Rapat Anggaran',
                'description' => 'Pembahasan anggaran kegiatan triwulan',
                'start_date' => Carbon::parse('2025-07-22 10:15:00'),
                'end_date' => Carbon::parse('2025-07-22 12:30:00'),
                'location' => 'Ruang Rapat Kecil',
            ],
            [
                'title' => 'Evaluasi Program',
                'description' => 'Evaluasi program kerja semester pertama',
                'start_date' => Carbon::parse('2025-07-23 14:00:00'),
                'end_date' => Carbon::parse('2025-07-23 16:00:00'),
                'location' => 'Ruang Rapat Utama',
            ],
            [
                'title' => 'Workshop Teknologi',
                'description' => 'Workshop tentang teknologi terbaru di bidang komunikasi',
                'start_date' => Carbon::parse('2025-07-25 09:00:00'),
                'end_date' => Carbon::parse('2025-07-25 15:00:00'),
                'location' => 'Ruang Pelatihan',
            ],
            [
                'title' => 'Kunjungan Tamu',
                'description' => 'Kunjungan dari instansi terkait',
                'start_date' => Carbon::parse('2025-07-26 13:00:00'),
                'end_date' => Carbon::parse('2025-07-26 15:00:00'),
                'location' => 'Ruang Tamu',
            ],
            [
                'title' => 'Monitoring Program',
                'description' => 'Monitoring program kerja bulanan',
                'start_date' => Carbon::parse('2025-07-28 10:30:00'),
                'end_date' => Carbon::parse('2025-07-28 12:00:00'),
                'location' => 'Ruang Rapat Kecil',
            ],
            [
                'title' => 'Rapat Pimpinan',
                'description' => 'Rapat pimpinan untuk evaluasi kinerja',
                'start_date' => Carbon::parse('2025-07-30 09:00:00'),
                'end_date' => Carbon::parse('2025-07-30 11:00:00'),
                'location' => 'Ruang Pimpinan',
            ],
        ];

        foreach ($agendas as $agenda) {
            Agenda::updateOrCreate(
                ['title' => $agenda['title']],
                $agenda
            );
        }
    }
}
