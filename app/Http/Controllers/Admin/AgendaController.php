<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation; 
use Illuminate\Http\Request;
use Carbon\Carbon;

class AgendaController extends Controller
{
    public function index()
    {
        // Update otomatis: jika tanggal kunjungan sudah lewat dan belum ada check-in → status = gagal
        Reservation::where('status', 'approved')
            ->whereDate('date_confirmed', '<', Carbon::today())
            ->whereDoesntHave('attendanceLogs') // belum pernah check-in
            ->update(['status' => 'gagal']);

        // Ambil data agenda yang masih berlaku (approved + tanggal >= hari ini + belum checkout)
        $reservations = Reservation::where('status', 'approved')
            ->whereDoesntHave('attendanceLogs', function ($q) {
                $q->whereNotNull('waktu_checkout'); // exclude yang sudah checkout
            })
            ->whereDate('date_confirmed', '>=', Carbon::today()) // hanya tanggal ke depan
            ->orderBy('date_confirmed', 'desc')
            ->get();

        return view('admin.agendas.index', compact('reservations'));
    }
}