<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agenda;
use App\Models\Pegawai;
use App\Models\Reservation;

class HomeController extends Controller
{
    public function index()
    {
        $totalAgendas = Agenda::count();
        $totalPegawai = Pegawai::count();
        $totalReservations = Reservation::count();
        $pendingReservations = Reservation::where('status', 'pending')->count();

        return view('layouts.app', compact(
            'totalAgendas',
            'totalPegawai',
            'totalReservations',
            'pendingReservations'
        ));
    }
}
