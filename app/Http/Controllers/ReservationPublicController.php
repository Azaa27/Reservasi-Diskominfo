<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Agenda;
use Illuminate\Support\Str;

class ReservationPublicController extends Controller
{

public function index()
{
    $agendas = Agenda::all();

    $events = $agendas->map(function ($agenda) {
        return [
            'title' => $agenda->title,
            'start' => $agenda->start_date,
            'end' => $agenda->end_date,
        ];
    });
// dd($events);
    return view('reservasi.agenda', ['events' => $events]);
}
    public function create()
    {
        return view('reservasi.form');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'instansi' => 'nullable|string',
        'email' => 'required|email',
        'whatsapp_number' => 'required|string',
        'purpose' => 'required|string',
        'surat_dinas' => 'nullable|file|mimes:pdf|max:2048',
    ]);

    $path = null;
    if ($request->hasFile('surat_dinas')) {
        $path = $request->file('surat_dinas')->store('surat_dinas', 'public');
    }

    // Generate ticket_number jika tidak ada (fallback)
    $ticketNumber = $request->input('ticket_number') ?? 'RSV-' . Str::upper(Str::random(8));

    // Pastikan ticket_number unik
    while (Reservation::where('ticket_number', $ticketNumber)->exists()) {
        $ticketNumber = 'RSV-' . Str::upper(Str::random(8));
    }

    Reservation::create([
        'ticket_number' => $ticketNumber,
        'name' => $request->name,
        'instansi' => $request->instansi,
        'email' => $request->email,
        'whatsapp_number' => $request->whatsapp_number,
        'purpose' => $request->purpose,
        'surat_dinas' => $path, // bisa null
        'status' => 'pending',
    ]);

    return redirect()->route('reservasi.create')->with([
        'success' => 'Pengajuan berhasil dikirim. Silakan tunggu konfirmasi via email.',
        'ticket_number' => $ticketNumber
    ]);
}
}
