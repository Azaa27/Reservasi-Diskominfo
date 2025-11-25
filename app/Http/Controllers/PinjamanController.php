<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pinjaman;

class PinjamanController extends Controller
{
    public function create()
    {
        return view('pinjaman.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'whatsapp_number' => 'required',
        'item_name' => 'required',
        'item_quantity' => 'required|numeric',
        'borrow_date' => 'required|date',
        'return_date' => 'required|date|after_or_equal:borrow_date',
        'purpose' => 'required',
        'surat_peminjaman' => '|file|mimes:pdf|max:2048',
    ]);

    // Upload file
    $filePath = null;
    if ($request->hasFile('surat_peminjaman')) {
        $filePath = $request->file('surat_peminjaman')->store('pinjaman', 'public');
    }

    // Generate nomor tiket
    $ticket = 'PNJ-'.rand(100000,999999).'-'.rand(100,999);

    // Simpan ke database dengan mapping field baru
    Pinjaman::create([
        'nomor_pinjaman' => $ticket,
        'nama_peminjam'  => $request->name,
        'instansi'       => $request->instansi,
        'email'          => $request->email,
        'whatsapp'       => $request->whatsapp_number,
        'item_name'      => $request->item_name,
        'item_quantity'  => $request->item_quantity,
        'borrow_date'    => $request->borrow_date,
        'return_date'    => $request->return_date,
        'keperluan'      => $request->purpose,
        'dokumen'        => $filePath,
        'status'         => 'pending',
    ]);

    return redirect()->back()->with([
        'success' => true,
        'ticket_number' => $ticket,
    ]);
}


    public function index()
    {
        // Ambil semua data pinjaman, urutkan terbaru
        $loans = Pinjaman::orderBy('created_at', 'desc')->get();

        // Kirim ke view
        return view('pinjaman.index', compact('loans'));
    }

    public function show($id)
    {
        $loan = Pinjaman::findOrFail($id);
        return view('pinjaman.show', compact('loan'));
    }
}