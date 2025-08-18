<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Guest;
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

    // Selalu buat entri baru di tabel guests (riwayat kunjungan)
    Guest::create([
        'nama'       => $reservation->name,
        'email'      => $reservation->email,
        'no_hp'      => $reservation->whatsapp_number,
        'instansi'   => $reservation->instansi,
        'keperluan'  => $reservation->purpose,
        'tanggal'    => now()->toDateString(), // gunakan tanggal check-in, bukan tanggal reservasi
        'jam'        => now()->format('H:i:s'), // jam check-in
        'barcode'    => $reservation->ticket_number,
        'foto_wajah' => null, // isi kalau ada
    ]);

    return back()->with('success', 'Check-in berhasil. Terima kasih!');
}
}