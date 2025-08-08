<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationValidationController extends Controller
{
    public function validateTicket($ticket_number)
    {
        $reservation = Reservation::where('ticket_number', $ticket_number)->first();

        if (!$reservation) {
            return response()->json([
                'status' => false,
                'message' => 'Tiket tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Tiket valid.',
            'data' => [
                'nama' => $reservation->name,
                'instansi' => $reservation->instansi,
                'email' => $reservation->email,
                'tanggal' => optional($reservation->created_at)->format('Y-m-d'),
                'jam' => optional($reservation->created_at)->format('H:i'),
                'keperluan' => $reservation->purpose,
            ]
        ]);
    }
}
