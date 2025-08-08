<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ReservationSeeder extends Seeder
{
    public function run()
    {
        Reservation::create([
            'name' => 'Ahmad Fauzi',
            'instansi' => 'Dinas Pendidikan',
            'email' => 'ahmad.fauzi@example.com',
            'purpose' => 'Koordinasi program pendidikan',
            'surat_dinas' => 'surat_dinas/sample-surat.pdf', // pastikan file dummy ada di public/storage/surat_dinas/sample-surat.pdf
            'to_meet' => 'Kepala Dinas Kominfo',
            'date_confirmed' => Carbon::now()->addDays(3)->toDateString(),
            'time_confirmed' => '10:00',
            'status' => 'pending',
            'checked_in' => false,
        ]);

        Reservation::create([
            'name' => 'Siti Nurhaliza',
            'instansi' => 'Kecamatan Ciamis',
            'email' => 'siti.nurhaliza@example.com',
            'purpose' => 'Pengajuan kerja sama',
            'surat_dinas' => 'surat_dinas/sample-surat2.pdf',
            'to_meet' => 'Sekretaris Dinas Kominfo',
            'date_confirmed' => Carbon::now()->addDays(5)->toDateString(),
            'time_confirmed' => '14:00',
            'status' => 'approved',
            'checked_in' => false,
        ]);
    }
}
