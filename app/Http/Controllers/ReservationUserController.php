<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;

class ReservationUserController extends Controller
{
    public function search(Request $request)
    {
        $keyword = $request->q;

        $reservation = Reservation::where('name', 'like', "%{$keyword}%")
            ->orWhere('ticket_number', 'like', "%{$keyword}%")
            ->first();

        if (!$reservation) {
            return view('reservasi.notfound');
        }

        return view('reservasi.detail', compact('reservation'));
    }

    public function downloadPdf($ticket_number)
    {
        $reservation = Reservation::where('ticket_number', $ticket_number)->firstOrFail();

        // Load Blade tiket
        $pdf = PDF::loadView('reservasi.ticket', compact('reservation'))
                ->setPaper('a4', 'portrait');

        $filename = 'Tiket_Reservasi_' . $reservation->ticket_number . '.pdf';

        return $pdf->download($filename);
    }

}