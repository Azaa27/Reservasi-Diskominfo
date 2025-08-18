<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        $agendas = Agenda::orderBy('created_at', 'desc')->get();
        return view('admin.agendas.index', compact('agendas'));
    }

    public function create()
    {
        return view('admin.agendas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'bidang' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'deskripsi' => 'nullable|string',
            'lokasi' => 'nullable|string',
        ]);

        Agenda::create($request->all());

        return redirect()->route('admin.agendas.index')
            ->with('success', 'Agenda berhasil ditambahkan');
    }

    public function show(Agenda $agenda)
    {
        return view('admin.agendas.show', compact('agenda'));
    }

    public function edit(Agenda $agenda)
    {
        return view('admin.agendas.edit', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'bidang' => 'required|string|max:255',
        // Karena input hanya jam, ubah validasi jadi string atau regex jam
        'start_date' => ['required', 'regex:/^\d{2}:\d{2}$/'], // format HH:mm
        'end_date' => ['required', 'regex:/^\d{2}:\d{2}$/'],   // format HH:mm
        'deskripsi' => 'nullable|string',
        'lokasi' => 'nullable|string',
    ]);

    // Ambil tanggal lama
    $startDateOnly = $agenda->start_date->format('Y-m-d');
    $endDateOnly = $agenda->end_date->format('Y-m-d');

    // Gabungkan tanggal lama dengan jam baru dari request
    $newStartDateTime = $startDateOnly . ' ' . $request->start_date . ':00';
    $newEndDateTime = $endDateOnly . ' ' . $request->end_date . ':00';

    $agenda->title = $request->title;
    $agenda->bidang = $request->bidang;
    $agenda->start_date = $newStartDateTime;
    $agenda->end_date = $newEndDateTime;
    $agenda->lokasi = $request->lokasi;
    $agenda->deskripsi = $request->deskripsi;

    $agenda->save();

    return redirect()->route('admin.agendas.index')
        ->with('success', 'Agenda berhasil diperbarui');
}


    public function destroy(Agenda $agenda)
    {
        $agenda->delete();
        return redirect()->route('admin.agendas.index')
            ->with('success', 'Agenda berhasil dihapus');
    }
}
