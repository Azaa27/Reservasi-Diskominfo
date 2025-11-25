<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;

class HomeController extends Controller
{
   public function index()
    {
        // Total agenda = reservasi approved dan belum checkout
        $totalAgendas = Reservation::where('status', 'approved')
            ->whereDoesntHave('attendanceLogs', function ($q) {
                $q->whereNotNull('waktu_checkout');
            })
            ->count();

        // Total reservasi aktif (belum checkout)
        $totalReservations = Reservation::whereDoesntHave('attendanceLogs', function ($q) {
                $q->whereNotNull('waktu_checkout');
            })
            ->count();

        return view('layouts.app', compact(
            'totalAgendas',
            'totalReservations'
        ));
    }
}