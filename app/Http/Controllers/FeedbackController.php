<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guest;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function searchPage()
    {
        return view('feedback.search');
    }

    // Cari tamu berdasarkan nama lengkap / email / barcode
    public function searchGuest(Request $request)
    {
        $keyword = trim($request->q);

        if ($keyword === '') {
            return redirect()->back()->with('error', 'Silakan masukkan nama lengkap / email / barcode.');
        }

        // Cari tamu di TABEL GUESTS (buku tamu)
        $guest = Guest::with(['latestAttendanceLog', 'feedbacks'])
            ->where('barcode', $keyword)
            ->first();

        // fallback: like
        if (!$guest) {
            $guest = Guest::with(['latestAttendanceLog', 'feedbacks'])
                ->where('barcode', 'like', "%{$keyword}%")
                ->first();
        }

        if (!$guest) {
            return redirect()->back()->with('error', 'Cari Berdasarkan No. Tiket.');
        }

        // Form hanya muncul jika sudah pernah checkin & checkout (opsional)
        $log = $guest->latestAttendanceLog;
        $canGiveFeedback = $log && $log->waktu_checkin;

        // ⚠ Reservation dihapus, cukup kirim guest + status
        return view('feedback.search', compact('guest', 'canGiveFeedback'));
    }

    // Simpan feedback
    public function store(Request $request)
    {
        $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'feedback_text' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        \App\Models\Feedback::create([
            'guest_id' => $request->guest_id,
            'reservation_id' => $request->reservation_id ?? null,
            'feedback_text' => $request->feedback_text,
            'rating' => $request->rating,
        ]);

        // simpan flash message
        return redirect()
            ->back()
            ->with('success', 'Feedback berhasil dikirim. Terimakasih.');
    }
}
