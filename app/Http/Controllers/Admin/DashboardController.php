<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda;
use App\Models\Pegawai;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_agendas' => Agenda::count(),
            'total_pegawai' => Pegawai::count(),
            'total_reservations' => Reservation::count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
        ];

        return view('admin.dashboard.index', compact('data'));
    }
    
}
