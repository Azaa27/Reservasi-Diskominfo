<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;

class AgendaController extends Controller
{
    public function index()
    {
        // Hanya agenda yang akan datang dan approved
        $agendas = Reservation::select(
                'id',
                'name as title',
                'email',
                'instansi',
                'purpose',
                'to_meet',
                'date_confirmed',
                'time_confirmed'
            )
            ->where('status', 'approved')
            ->whereDate('date_confirmed', '>=', now()) // agenda mendatang
            ->orderBy('date_confirmed', 'asc')
            ->get()
            ->map(function ($item) {
                // Tentukan end time default +1 jam jika ada start
                $endTime = $item->time_confirmed
                    ? date('H:i', strtotime($item->time_confirmed) + 3600)
                    : null;

                return [
                    'id'       => $item->id,
                    'title'    => $item->title,
                    'email'    => $item->email,
                    'instansi' => $item->instansi ?? "-",
                    'purpose'  => $item->purpose ?? "-",
                    'to_meet'  => $item->to_meet ?? "-",
                    'date'     => $item->date_confirmed, // YYYY-MM-DD
                    'start'    => $item->time_confirmed, // HH:mm
                    'end'      => $endTime,              // HH:mm
                ];
            });

        return response()->json($agendas);
    }
}
