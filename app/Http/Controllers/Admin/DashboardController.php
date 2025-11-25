<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda;
use App\Models\Pegawai;
use App\Models\Reservation;
use App\Models\Guest;
use App\Models\AttendanceLog;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
{
    $data = [
        'total_reservations' => Reservation::whereDoesntHave('attendanceLogs', function ($q) {
                                    $q->whereNotNull('waktu_checkout');
                                })
                                ->count(),
        'pending_reservations' => Reservation::where('status', 'pending')->count(),
    ];

    // ambil aktivitas terbaru hanya tamu yang masih "hadir"
    $aktivitas = AttendanceLog::with('guest')
        ->where('created_at', '>=', Carbon::now()->subDay()) // hanya 1 hari terakhir
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();

    return view('admin.dashboard.index', compact('data', 'aktivitas'));
}
}
