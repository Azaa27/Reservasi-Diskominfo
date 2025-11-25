<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guest;
use App\Models\AttendanceLog;
use App\Models\Reservation;
use App\Models\Feedback;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Display the guest book with all visitor data
     */
    public function bukuTamu(Request $request)
    {
        try {
            // Query tamu manual (guest)
            $queryGuests = DB::table('guests')
                ->leftJoin('attendance_logs', function($join) {
                    $join->on('guests.id', '=', 'attendance_logs.guest_id')
                        ->whereRaw('attendance_logs.id = (SELECT MAX(id) FROM attendance_logs al WHERE al.guest_id = guests.id)');
                })
                ->select(
                    'guests.id',
                    'guests.nama',
                    'guests.email',
                    'guests.no_hp',
                    'guests.instansi',
                    'guests.keperluan',
                    'guests.tanggal',
                    'guests.jam',
                    'guests.barcode',
                    'guests.ticket_number',
                    'guests.foto_wajah',
                    'guests.created_at as tgl_registrasi',
                    'attendance_logs.waktu_checkin',
                    'attendance_logs.waktu_checkout',
                    DB::raw("attendance_logs.status as status_attendance"),
                    DB::raw("'guest' as sumber")
                );

            // Query untuk reservasi gagal
            $queryReservations = DB::table('reservations')
                ->where('status', 'gagal')
                ->select(
                    'reservations.id',
                    'reservations.name as nama',
                    'reservations.email',
                    'reservations.whatsapp_number as no_hp', // ✅ fix
                    'reservations.instansi',
                    'reservations.purpose as keperluan',
                    'reservations.date_confirmed as tanggal',
                    'reservations.time_confirmed as jam',
                    'reservations.ticket_number as barcode', // ✅ fix
                    'reservations.ticket_number',
                    DB::raw("NULL as foto_wajah"),
                    'reservations.created_at as tgl_registrasi',
                    DB::raw("NULL as waktu_checkin"),
                    DB::raw("NULL as waktu_checkout"),
                    DB::raw("'gagal' as status_attendance"),
                    DB::raw("'reservation' as sumber")
                );

            // Gabungkan query guest + reservasi gagal
            $unionQuery = $queryGuests->unionAll($queryReservations);

            // Bungkus union biar bisa di-order & paginate
            $bukuTamu = DB::table(DB::raw("({$unionQuery->toSql()}) as combined"))
                ->mergeBindings($unionQuery)
                ->orderBy('tgl_registrasi', 'desc')
                ->paginate(20);

            // Statistik tetap sama
            $statistik = [
                'total_tamu' => Guest::count(),
                'total_checkin' => AttendanceLog::whereNotNull('waktu_checkin')->count(),
                'total_checkout' => AttendanceLog::whereNotNull('waktu_checkout')->count(),
                'tamu_aktif' => AttendanceLog::where('status', 'hadir')->count(),
                'total_feedback' => \App\Models\Feedback::count(),
                'rating_rata' => round(\App\Models\Feedback::avg('rating') ?: 0, 1),
                'tamu_hari_ini' => Guest::whereDate('created_at', today())->count(),
                'tamu_kemarin' => Guest::whereDate('created_at', today()->subDay())->count(),
                'tamu_minggu_ini' => Guest::whereBetween('created_at', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ])->count(),
                'tamu_bulan_ini' => Guest::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->count(),
                'reservasi_pending' => \App\Models\Reservation::where('status', 'pending')->count(),
                'last_updated' => now(),
            ];

            return view('admin.buku-tamu.index', compact('bukuTamu', 'statistik'));

        } catch (\Exception $e) {
            dd($e);
            \Log::error('Error in bukuTamu: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }



    /**
     * Show detailed information of a guest
     */
    public function showGuestDetail($id)
    {
        $guest = Guest::with(['feedbacks', 'latestAttendanceLog'])
                    ->findOrFail($id);

        return view('admin.buku-tamu.detail', compact('guest'));
    }

    /**
     * Export guest book data to PDF
     */
    public function exportBukuTamuPdf(Request $request)
    {
        try {
            $query = DB::table('guests')
                ->leftJoin('attendance_logs', function($join) {
                    $join->on('guests.id', '=', 'attendance_logs.guest_id')
                         ->whereRaw('attendance_logs.id = (SELECT MAX(id) FROM attendance_logs al WHERE al.guest_id = guests.id)');
                })
                ->select(
                    'guests.nama',
                    'guests.email',
                    'guests.no_hp',
                    'guests.instansi',
                    'guests.keperluan',
                    'guests.tanggal',
                    'guests.jam',
                    'guests.created_at as tgl_registrasi',
                    'attendance_logs.waktu_checkin',
                    'attendance_logs.waktu_checkout',
                    'attendance_logs.status as status_attendance'
                )
                ->orderBy('guests.created_at', 'desc');

            // Apply same filters as in bukuTamu method
            if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
                $query->whereBetween('guests.created_at', [
                    $request->tanggal_dari . ' 00:00:00',
                    $request->tanggal_sampai . ' 23:59:59'
                ]);
            } elseif ($request->filled('tanggal_dari')) {
                $query->whereDate('guests.created_at', '>=', $request->tanggal_dari);
            } elseif ($request->filled('tanggal_sampai')) {
                $query->whereDate('guests.created_at', '<=', $request->tanggal_sampai);
            }

            if ($request->filled('status')) {
                $query->where('attendance_logs.status', $request->status);
            }

            if ($request->filled('instansi')) {
                $query->where('guests.instansi', 'like', '%' . $request->instansi . '%');
            }

            if ($request->filled('nama')) {
                $query->where('guests.nama', 'like', '%' . $request->nama . '%');
            }

            $data = $query->get();

            // Statistics for PDF
            $statistik = [
                'total_tamu' => Guest::count(),
                'total_checkin' => AttendanceLog::whereNotNull('waktu_checkin')->count(),
                'total_checkout' => AttendanceLog::whereNotNull('waktu_checkout')->count(),
                'tamu_aktif' => AttendanceLog::where('status', 'hadir')->count(),
                'total_feedback' => \App\Models\Feedback::count(),
                'rating_rata' => round(\App\Models\Feedback::avg('rating') ?: 0, 1),
                'tamu_hari_ini' => Guest::whereDate('created_at', today())->count(),
                'reservasi_pending' => \App\Models\Reservation::where('status', 'pending')->count(),
            ];

            // Determine period text
            $periode = '';
            if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
                $periode = \Carbon\Carbon::parse($request->tanggal_dari)->format('d/m/Y') . ' - ' . \Carbon\Carbon::parse($request->tanggal_sampai)->format('d/m/Y');
            } elseif ($request->filled('tanggal_dari')) {
                $periode = 'Mulai ' . \Carbon\Carbon::parse($request->tanggal_dari)->format('d/m/Y');
            } elseif ($request->filled('tanggal_sampai')) {
                $periode = 'Sampai ' . \Carbon\Carbon::parse($request->tanggal_sampai)->format('d/m/Y');
            } else {
                $periode = 'Semua Data';
            }

            // Create PDF with landscape orientation for better table display
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.buku-tamu.pdf', [
                'data' => $data,
                'statistik' => $statistik,
                'periode' => $periode,
                'tanggal_cetak' => now()->format('d/m/Y H:i:s'),
                'filters' => $request->only(['tanggal_dari', 'tanggal_sampai', 'status', 'instansi', 'nama'])
            ]);

            // Set paper size and orientation
            $pdf->setPaper('A4', 'landscape');
            
            // Generate filename
            $filename = 'laporan_buku_tamu_';
            if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
                $filename .= \Carbon\Carbon::parse($request->tanggal_dari)->format('Ymd') . '_' . 
                           \Carbon\Carbon::parse($request->tanggal_sampai)->format('Ymd') . '_';
            }
            $filename .= date('Y-m-d_H-i-s') . '.pdf';
            
            return $pdf->download($filename);

        } catch (\Exception $e) {
            \Log::error('Error in exportBukuTamuPdf: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengexport PDF: ' . $e->getMessage());
        }
    }


    /**
     * Validasi check-in tamu
     */
    public function validateCheckin(Request $request)
    {
        $barcode = $request->barcode;

        // cari tamu berdasarkan barcode
        $guest = Guest::where('barcode', $barcode)->first();

        if (!$guest) {
            return response()->json(['message' => 'Tamu tidak ditemukan'], 404);
        }

        // ambil reservasi terkait
        $reservation = Reservation::where('id', $guest->reservation_id)->first();

        if (!$reservation) {
            return response()->json(['message' => 'Reservasi tidak ditemukan'], 404);
        }

        // ✅ validasi: hanya bisa check-in pada hari H sesuai date_confirmed
        $today = now()->toDateString();
        if ($reservation->date_confirmed !== $today) {
            return response()->json([
                'message' => 'Check-in hanya bisa dilakukan pada tanggal kunjungan: '
                        . \Carbon\Carbon::parse($reservation->date_confirmed)->translatedFormat('d F Y')
            ], 400);
        }

        // cek apakah sudah pernah check-in
        $alreadyCheckin = AttendanceLog::where('guest_id', $guest->id)
            ->where('reservation_id', $reservation->id)
            ->whereNotNull('waktu_checkin')
            ->exists();

        if ($alreadyCheckin) {
            return response()->json(['message' => 'Tamu sudah check-in sebelumnya'], 400);
        }

        // simpan log check-in
        AttendanceLog::create([
            'guest_id'       => $guest->id,
            'reservation_id' => $reservation->id,
            'waktu_checkin'  => now(),
            'status'         => 'hadir',
        ]);

        return response()->json(['message' => 'Check-in berhasil']);
    }

    /**
     * Validasi check-out tamu
     */
    public function validateCheckout(Request $request, $ticket_number)
{
    $reservation = Reservation::where('ticket_number', $ticket_number)->first();

    if (!$reservation) {
        return redirect()->back()->with('error', 'Reservasi tidak ditemukan.');
    }

    $attendance = $reservation->latestAttendanceLog; // ambil log terbaru

    if (!$attendance) {
        return redirect()->back()->with('error', 'Tamu belum melakukan check-in.');
    }

    if ($attendance->waktu_checkout) {
        return redirect()->back()->with('info', 'Tamu sudah melakukan checkout sebelumnya.');
    }

    // ✅ CEK FEEDBACK DULU
    $guest = Guest::find($attendance->guest_id);

    $feedbackExists = Feedback::where('guest_id', $guest->id)
        ->whereDate('created_at', now()->toDateString()) // opsional: hanya feedback hari ini
        ->exists();

    if (!$feedbackExists) {
        return redirect()->back()->with('error', 'Tamu belum mengisi feedback, tidak dapat melakukan checkout.');
    }

    // ✅ Jika sudah isi feedback, lanjut checkout
    $attendance->update([
        'waktu_checkout' => Carbon::now(),
        'status' => 'pulang'
    ]);

    return redirect()->back()->with('success', 'Checkout berhasil pada ' . now()->format('d/m/Y H:i'));
}

    /**
     * Get statistics for dashboard
     */
    public function getStatistik()
    {
        try {
            $statistik = [
                'total_tamu' => Guest::count(),
                'total_checkin' => AttendanceLog::whereNotNull('waktu_checkin')->count(),
                'total_checkout' => AttendanceLog::whereNotNull('waktu_checkout')->count(),
                'tamu_aktif' => AttendanceLog::where('status', 'hadir')->count(),
                'total_feedback' => Feedback::count(),
                'rating_rata' => round(Feedback::avg('rating') ?: 0, 1),
                'tamu_hari_ini' => Guest::whereDate('created_at', today())->count(),
                'tamu_kemarin' => Guest::whereDate('created_at', today()->subDay())->count(),
                'tamu_minggu_ini' => Guest::whereBetween('created_at', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ])->count(),
                'tamu_bulan_ini' => Guest::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->count(),
                'reservasi_pending' => Reservation::where('status', 'pending')->count(),
                'last_updated' => now()->format('Y-m-d H:i:s'),
            ];

            return response()->json([
                'success' => true,
                'data' => $statistik
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function detailTamu($id)
    {
        // Coba cari data di Guest (tamu hadir)
        $guest = Guest::with(['attendanceLogs', 'feedbacks'])->find($id);

        if (!$guest) {
            // Kalau tidak ada di Guest, coba ambil dari Reservation (tamu gagal)
            $reservation = Reservation::findOrFail($id);

            // Buat object mirip Guest supaya view tidak error
            $guest = (object)[
                'id' => $reservation->id,
                'nama' => $reservation->name,
                'email' => $reservation->email,
                'no_hp' => $reservation->whatsapp_number,
                'instansi' => $reservation->instansi,
                'keperluan' => $reservation->purpose,
                'tanggal' => $reservation->date_confirmed,
                'jam' => $reservation->time_confirmed,
                'barcode' => $reservation->ticket_number,
                'status' => $reservation->status,
                'created_at' => $reservation->created_at,

                // Biar kompatibel dengan blade
                'attendanceLogs' => collect(), 
                'feedbacks' => collect(),
            ];
        }

        return view('admin.buku-tamu.detail', compact('guest'));
    }
}
