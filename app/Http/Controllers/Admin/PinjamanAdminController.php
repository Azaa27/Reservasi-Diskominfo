<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pinjaman;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use Exception;

class PinjamanAdminController extends Controller
{
    /**
     * Generate nomor pinjaman otomatis
     * Format: PJ-20251114-001
     */
    private function generateNomorPinjaman()
    {
        $last = Pinjaman::latest()->first();
        $next = $last ? $last->id + 1 : 1;

        return 'PJ-' . date('Ymd') . '-' . str_pad($next, 3, '0', STR_PAD_LEFT);
    }

    // Form tambah peminjaman
    public function create()
    {
        $nomor_pinjaman = $this->generateNomorPinjaman();
        return view('admin.pinjaman.create', compact('nomor_pinjaman'));
    }

    // Simpan peminjaman baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peminjam' => 'required',
            'instansi' => 'required',
            'email' => 'required|email',
            'whatsapp' => 'required',
            'item_name' => 'required',
            'item_quantity' => 'required|integer|min=1',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date',
            'keperluan' => 'required',
            'dokumen' => 'nullable|file|mimes:pdf,jpg,png,jpeg',
            'status' => 'required',
        ]);

        // Generate nomor otomatis
        $validated['nomor_pinjaman'] = $this->generateNomorPinjaman();

        // Upload dokumen jika ada
        if ($request->hasFile('dokumen')) {
            $validated['dokumen'] = $request->file('dokumen')->store('dokumen_pinjaman', 'public');
        }

        Pinjaman::create($validated);

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    // Tampilkan daftar semua pinjaman
    public function index()
    {
        $loans = Pinjaman::orderBy('created_at', 'desc')->get();
        return view('admin.reservations.index', compact('loans'));
    }

    // Tampilkan detail pinjaman
    public function show(Pinjaman $loan)
    {
        return view('admin.loans.show', compact('loan'));
    }

    // Setujui pinjaman
    public function approve(Request $request, Pinjaman $loan)
    {
        try {
            $loan->status = 'approved';
            $loan->save();

            // (Opsional) Kirim email notifikasi
            if ($loan->email) {
                Mail::send('emails.loan_approved', ['loan' => $loan], function ($message) use ($loan) {
                    $message->to($loan->email)
                        ->subject('Pengajuan Peminjaman Disetujui');
                });
            }

            return redirect()->route('admin.loans.index')->with('success', 'Pengajuan disetujui.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menyetujui: ' . $e->getMessage());
        }
    }

    // Tolak pinjaman
    public function reject(Request $request, Pinjaman $loan)
    {
        try {
            $loan->status = 'rejected';
            $loan->save();

            return redirect()->route('admin.loans.index')->with('success', 'Pengajuan ditolak.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menolak: ' . $e->getMessage());
        }
    }

    // Cetak tiket peminjaman PDF
    public function cetakTiket(Pinjaman $loan)
    {
        $pdf = Pdf::loadView('pdf.tiket_pinjaman', compact('loan'));
        return $pdf->stream('tiket-peminjaman-' . $loan->nomor_pinjaman . '.pdf');
    }
}