<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationApiController extends Controller
{
    public function show($ticket_number)
    {
        $reservation = Reservation::where('ticket_number', $ticket_number)->first();

        if (!$reservation) {
            return response()->json([
                'success' => false,
                'message' => 'Kode reservasi tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data reservasi ditemukan.',
            'data' => [
                'name' => $reservation->name,
                'ticket_number' => $reservation->ticket_number,
                'status' => $reservation->status,
                'checked_in' => $reservation->checked_in,
                'checked_in_at' => $reservation->checked_in_at,
                'created_at' => $reservation->created_at,
            ],
        ]);
    }
}
