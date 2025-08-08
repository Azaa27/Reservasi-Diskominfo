<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agenda;
use Carbon\Carbon;

class AgendaPageController extends Controller
{
    public function index()
    {
        // Ambil agenda yang akan datang (dari hari ini ke depan)
        $agendas = Agenda::where('start_date', '>=', Carbon::today())
                        ->orderBy('start_date', 'asc')
                        ->take(6) // Ambil 6 agenda terdekat
                        ->get();

        return view('reservasi.agenda', compact('agendas'));
    }
}
