<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Guest;
use App\Models\AttendanceLog; // pastikan model ini sudah ada
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservationValidationController extends Controller
{
    public function show($ticket_number)
    {
        $reservation = Reservation::where('ticket_number', $ticket_number)->firstOrFail();

        return view('reservation.validation', compact('reservation'));
    }

    public function checkIn(Request $request, $ticket_number)
    {
        $reservation = Reservation::where('ticket_number', $ticket_number)->firstOrFail();

        if ($reservation->status !== 'approved') {
            return back()->with('error', 'Reservasi belum disetujui.');
        }

        if ($reservation->checked_in) {
            return back()->with('info', 'Anda sudah melakukan check-in.');
        }

        // Update status di tabel reservations
        $reservation->checked_in = true;
        $reservation->checked_in_at = now();
        $reservation->save();

        // Tambah ke tabel guests (riwayat kunjungan)
        $guest = Guest::create([
            'nama'       => $reservation->name,
            'email'      => $reservation->email,
            'no_hp'      => $reservation->whatsapp_number,
            'instansi'   => $reservation->instansi,
            'keperluan'  => $reservation->purpose,
            'tanggal'    => now()->toDateString(),
            'jam'        => now()->format('H:i:s'),
            'barcode'    => $reservation->ticket_number,
            'foto_wajah' => null,
        ]);

        // Tambah ke tabel attendance_logs (untuk penanda check-in sukses)
        AttendanceLog::create([
            'guest_id'       => $guest->id,
            'reservation_id' => $reservation->id,
            'waktu_checkin'  => now(),
            'status'         => 'hadir',
        ]);

        return back()->with('success', 'Check-in berhasil. Terima kasih!');
    }

    public function checkOut(Request $request, $ticket_number)
    {
        $reservation = Reservation::where('ticket_number', $ticket_number)->firstOrFail();

        // Cek apakah sudah check-in
        if (!$reservation->checked_in) {
            return back()->with('error', 'Tamu belum melakukan check-in.');
        }

        // Cek kalau sudah checkout sebelumnya
        if ($reservation->checked_out) {
            return back()->with('info', 'Tamu sudah melakukan check-out.');
        }

        // Update status di tabel reservations
        $reservation->checked_out = true;
        $reservation->checked_out_at = now();
        $reservation->save();

        // Update status di attendance_logs
        $attendanceLog = AttendanceLog::where('reservation_id', $reservation->id)
            ->latest()
            ->first();

        if ($attendanceLog) {
            $attendanceLog->update([
                'waktu_checkout' => now(),
                'status' => 'selesai'
            ]);
        }

        return back()->with('success', 'Check-out berhasil. Terima kasih!');
    }
}
