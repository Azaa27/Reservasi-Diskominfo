<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;

class ReservationUserController extends Controller
{
    public function search(Request $request)
    {
        $keyword = $request->q;

        // Cari berdasarkan ticket_number (harus sama persis)
        $reservation = Reservation::where('ticket_number', $keyword)->first();

        if (!$reservation) {
            return redirect()->back()
                ->withInput()
                ->with('ticket_error', 'Tiket dengan kode "' . $keyword . '" tidak ditemukan.');
        }

        return view('reservasi.detail', compact('reservation'));
    }
}
