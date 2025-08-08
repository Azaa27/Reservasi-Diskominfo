<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guest;
use App\Models\AttendanceLog;
use App\Models\Reservation;
use App\Models\Feedback;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display the guest book with all visitor data
     */
    public function bukuTamu(Request $request)
    {
        try {
            // Query untuk mendapatkan data tamu dengan attendance logs (tanpa duplikasi)
            $query = DB::table('guests')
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
                    'guests.foto_wajah',
                    'guests.created_at as tgl_registrasi',
                    'attendance_logs.waktu_checkin',
                    'attendance_logs.waktu_checkout',
                    'attendance_logs.status as status_attendance'
                )
                ->orderBy('guests.created_at', 'desc');

            // Filter berdasarkan parameter yang diberikan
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

            // Pagination
            $bukuTamu = $query->paginate(20);

            // Statistik dari database nyata - selalu up-to-date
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
            \Log::error('Error in bukuTamu: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show detailed information of a guest
     */
    public function showGuestDetail($id)
    {
        try {
            $guest = Guest::with(['attendanceLogs', 'feedbacks'])->findOrFail($id);
            
            return view('admin.buku-tamu.detail', compact('guest'));
            
        } catch (\Exception $e) {
            \Log::error('Error in showGuestDetail: ' . $e->getMessage());
            return back()->with('error', 'Tamu tidak ditemukan');
        }
    }

    /**
     * Export guest book data to Excel format (using CSV with .xlsx extension)
     */
    public function exportBukuTamuExcel(Request $request)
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
                    'guests.barcode',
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

            // Generate filename with timestamp and filters
            $filename = 'buku_tamu_excel_';
            if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
                $filename .= \Carbon\Carbon::parse($request->tanggal_dari)->format('Ymd') . '_' . 
                           \Carbon\Carbon::parse($request->tanggal_sampai)->format('Ymd') . '_';
            }
            $filename .= date('Y-m-d_H-i-s') . '.csv';
            
            $headers = [
                'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ];

            $callback = function() use ($data, $request) {
                $file = fopen('php://output', 'w');
                
                // Add BOM for UTF-8 to ensure proper character encoding in Excel
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                
                // Add export metadata with Excel-friendly formatting
                fputcsv($file, ['LAPORAN BUKU TAMU - DINAS KOMUNIKASI DAN INFORMATIKA'], "\t");
                fputcsv($file, [''], "\t");
                fputcsv($file, ['Diekspor pada', date('d/m/Y H:i:s')], "\t");
                fputcsv($file, ['Total Data', count($data) . ' pengunjung'], "\t");
                fputcsv($file, ['Format', 'Excel-Compatible CSV'], "\t");
                
                // Add applied filters
                if ($request->filled('tanggal_dari') || $request->filled('tanggal_sampai') || 
                    $request->filled('status') || $request->filled('instansi') || $request->filled('nama')) {
                    fputcsv($file, [''], "\t");
                    fputcsv($file, ['FILTER YANG DITERAPKAN:'], "\t");
                    
                    if ($request->filled('tanggal_dari')) {
                        fputcsv($file, ['Tanggal Dari', \Carbon\Carbon::parse($request->tanggal_dari)->format('d/m/Y')], "\t");
                    }
                    if ($request->filled('tanggal_sampai')) {
                        fputcsv($file, ['Tanggal Sampai', \Carbon\Carbon::parse($request->tanggal_sampai)->format('d/m/Y')], "\t");
                    }
                    if ($request->filled('status')) {
                        fputcsv($file, ['Status', ucfirst($request->status)], "\t");
                    }
                    if ($request->filled('instansi')) {
                        fputcsv($file, ['Instansi', $request->instansi], "\t");
                    }
                    if ($request->filled('nama')) {
                        fputcsv($file, ['Nama', $request->nama], "\t");
                    }
                }
                
                fputcsv($file, [''], "\t");
                fputcsv($file, ['DATA PENGUNJUNG:'], "\t");
                fputcsv($file, [''], "\t");
                
                // CSV Header with tab separator for better Excel formatting
                fputcsv($file, [
                    'No',
                    'Nama Lengkap',
                    'Email',
                    'Nomor HP',
                    'Instansi/Organisasi',
                    'Keperluan Kunjungan',
                    'Tanggal Kunjungan',
                    'Jam Kunjungan',
                    'Kode Barcode',
                    'Tanggal Registrasi',
                    'Waktu Check-in',
                    'Waktu Check-out',
                    'Status Kunjungan',
                    'Durasi Kunjungan (menit)'
                ], "\t");

                // CSV Data
                foreach ($data as $index => $row) {
                    // Calculate duration if both check-in and check-out exist
                    $durasi = '';
                    if ($row->waktu_checkin && $row->waktu_checkout) {
                        $checkin = \Carbon\Carbon::parse($row->waktu_checkin);
                        $checkout = \Carbon\Carbon::parse($row->waktu_checkout);
                        $durasi = $checkin->diffInMinutes($checkout);
                    }
                    
                    // Status mapping
                    $status = 'Belum Check-in';
                    if ($row->status_attendance === 'pulang') {
                        $status = 'Selesai Berkunjung';
                    } elseif ($row->status_attendance === 'hadir') {
                        $status = 'Sedang Berkunjung';
                    }
                    
                    fputcsv($file, [
                        $index + 1,
                        $row->nama,
                        $row->email,
                        "'" . $row->no_hp, // Add apostrophe to prevent Excel from treating as number
                        $row->instansi,
                        $row->keperluan,
                        $row->tanggal ? \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') : '',
                        $row->jam,
                        $row->barcode,
                        $row->tgl_registrasi ? \Carbon\Carbon::parse($row->tgl_registrasi)->format('d/m/Y H:i') : '',
                        $row->waktu_checkin ? \Carbon\Carbon::parse($row->waktu_checkin)->format('d/m/Y H:i') : 'Belum Check-in',
                        $row->waktu_checkout ? \Carbon\Carbon::parse($row->waktu_checkout)->format('d/m/Y H:i') : 'Belum Check-out',
                        $status,
                        $durasi
                    ], "\t");
                }
                
                // Add summary statistics at the end
                fputcsv($file, [''], "\t");
                fputcsv($file, ['RINGKASAN STATISTIK:'], "\t");
                fputcsv($file, ['Total Pengunjung', count($data)], "\t");
                fputcsv($file, ['Yang Sudah Check-in', collect($data)->where('waktu_checkin', '!=', null)->count()], "\t");
                fputcsv($file, ['Yang Sudah Check-out', collect($data)->where('waktu_checkout', '!=', null)->count()], "\t");
                fputcsv($file, ['Yang Masih Berkunjung', collect($data)->where('status_attendance', 'hadir')->count()], "\t");

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            \Log::error('Error in exportBukuTamuExcel: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengexport Excel: ' . $e->getMessage());
        }
    }

    /**
     * Export guest book data to CSV
     */
    public function exportBukuTamu(Request $request)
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
                    'guests.barcode',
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

            // Generate filename with timestamp and filters
            $filename = 'buku_tamu_';
            if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
                $filename .= \Carbon\Carbon::parse($request->tanggal_dari)->format('Ymd') . '_' . 
                           \Carbon\Carbon::parse($request->tanggal_sampai)->format('Ymd') . '_';
            }
            $filename .= date('Y-m-d_H-i-s') . '.csv';
            
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ];

            $callback = function() use ($data, $request) {
                $file = fopen('php://output', 'w');
                
                // Add BOM for UTF-8 to ensure proper character encoding in Excel
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                
                // Add export metadata
                fputcsv($file, ['LAPORAN BUKU TAMU - DINAS KOMUNIKASI DAN INFORMATIKA']);
                fputcsv($file, ['']);
                fputcsv($file, ['Diekspor pada', date('d/m/Y H:i:s')]);
                fputcsv($file, ['Total Data', count($data) . ' pengunjung']);
                
                // Add applied filters
                if ($request->filled('tanggal_dari') || $request->filled('tanggal_sampai') || 
                    $request->filled('status') || $request->filled('instansi') || $request->filled('nama')) {
                    fputcsv($file, ['']);
                    fputcsv($file, ['FILTER YANG DITERAPKAN:']);
                    
                    if ($request->filled('tanggal_dari')) {
                        fputcsv($file, ['Tanggal Dari', \Carbon\Carbon::parse($request->tanggal_dari)->format('d/m/Y')]);
                    }
                    if ($request->filled('tanggal_sampai')) {
                        fputcsv($file, ['Tanggal Sampai', \Carbon\Carbon::parse($request->tanggal_sampai)->format('d/m/Y')]);
                    }
                    if ($request->filled('status')) {
                        fputcsv($file, ['Status', ucfirst($request->status)]);
                    }
                    if ($request->filled('instansi')) {
                        fputcsv($file, ['Instansi', $request->instansi]);
                    }
                    if ($request->filled('nama')) {
                        fputcsv($file, ['Nama', $request->nama]);
                    }
                }
                
                fputcsv($file, ['']);
                fputcsv($file, ['DATA PENGUNJUNG:']);
                
                // CSV Header
                fputcsv($file, [
                    'No',
                    'Nama Lengkap',
                    'Email',
                    'Nomor HP',
                    'Instansi/Organisasi',
                    'Keperluan Kunjungan',
                    'Tanggal Kunjungan',
                    'Jam Kunjungan',
                    'Kode Barcode',
                    'Tanggal Registrasi',
                    'Waktu Check-in',
                    'Waktu Check-out',
                    'Status Kunjungan',
                    'Durasi Kunjungan (menit)'
                ]);

                // CSV Data
                foreach ($data as $index => $row) {
                    // Calculate duration if both check-in and check-out exist
                    $durasi = '';
                    if ($row->waktu_checkin && $row->waktu_checkout) {
                        $checkin = \Carbon\Carbon::parse($row->waktu_checkin);
                        $checkout = \Carbon\Carbon::parse($row->waktu_checkout);
                        $durasi = $checkin->diffInMinutes($checkout) . ' menit';
                    }
                    
                    // Status mapping
                    $status = 'Belum Check-in';
                    if ($row->status_attendance === 'pulang') {
                        $status = 'Selesai Berkunjung';
                    } elseif ($row->status_attendance === 'hadir') {
                        $status = 'Sedang Berkunjung';
                    }
                    
                    fputcsv($file, [
                        $index + 1,
                        $row->nama,
                        $row->email,
                        $row->no_hp,
                        $row->instansi,
                        $row->keperluan,
                        $row->tanggal ? \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') : '',
                        $row->jam,
                        $row->barcode,
                        $row->tgl_registrasi ? \Carbon\Carbon::parse($row->tgl_registrasi)->format('d/m/Y H:i') : '',
                        $row->waktu_checkin ? \Carbon\Carbon::parse($row->waktu_checkin)->format('d/m/Y H:i') : 'Belum Check-in',
                        $row->waktu_checkout ? \Carbon\Carbon::parse($row->waktu_checkout)->format('d/m/Y H:i') : 'Belum Check-out',
                        $status,
                        $durasi
                    ]);
                }
                
                // Add summary statistics at the end
                fputcsv($file, ['']);
                fputcsv($file, ['RINGKASAN STATISTIK:']);
                fputcsv($file, ['Total Pengunjung', count($data)]);
                fputcsv($file, ['Yang Sudah Check-in', collect($data)->where('waktu_checkin', '!=', null)->count()]);
                fputcsv($file, ['Yang Sudah Check-out', collect($data)->where('waktu_checkout', '!=', null)->count()]);
                fputcsv($file, ['Yang Masih Berkunjung', collect($data)->where('status_attendance', 'hadir')->count()]);

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            \Log::error('Error in exportBukuTamu: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengexport data: ' . $e->getMessage());
        }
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
}