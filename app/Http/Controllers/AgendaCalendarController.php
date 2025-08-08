<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda;
use Carbon\Carbon;

class AgendaCalendarController extends Controller
{
    public function index()
    {
        $agendas = Agenda::all();
        return view('reservasi.agenda-calendar', compact('agendas'));
    }

    public function getEvents()
    {
        $agendas = Agenda::all();
        $events = [];

        foreach ($agendas as $agenda) {
            $events[] = [
                'id' => $agenda->id,
                'title' => $agenda->title,
                'start' => Carbon::parse($agenda->start_date)->format('Y-m-d\TH:i:s'),
                'end' => $agenda->end_date ? Carbon::parse($agenda->end_date)->format('Y-m-d\TH:i:s') : null,
                'description' => $agenda->description ?? $agenda->deskripsi,
                'location' => $agenda->location ?? $agenda->lokasi,
                'bidang' => $agenda->bidang,
                'className' => $this->getEventClassName($agenda->bidang),
                'extendedProps' => [
                    'jam' => Carbon::parse($agenda->start_date)->format('H:i'),
                    'lokasi' => $agenda->location ?? $agenda->lokasi,
                    'deskripsi' => $agenda->description ?? $agenda->deskripsi,
                    'bidang' => $agenda->bidang
                ]
            ];
        }

        return response()->json($events);
    }

    private function getEventClassName($bidang)
    {
        // Assign different colors based on bidang
        $colors = [
            'Sekretariat' => 'fc-event-blue',
            'Informasi' => 'fc-event-green', 
            'Komunikasi' => 'fc-event-orange',
            'Statistik' => 'fc-event-red',
            'Persandian' => 'fc-event-purple',
            'default' => 'fc-event-blue'
        ];

        return $colors[$bidang] ?? $colors['default'];
    }
}
