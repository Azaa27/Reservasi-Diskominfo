<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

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

        $reservation->checked_in = true;
        $reservation->checked_in_at = now();
        $reservation->save();

        return back()->with('success', 'Check-in berhasil. Terima kasih!');
    }
}