<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda;
use Carbon\Carbon;
class AgendaController extends Controller
{
    public function agendaToday()
    {
        $events = Agenda::whereDate('start_date', now()->toDateString())
        ->whereTime('start_date', '>', now()->format('H:i:s'))
        ->get();

    return view('agenda.today', compact('events'));
    }
}