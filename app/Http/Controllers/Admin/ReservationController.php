<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Str;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Mail;

class ReservationController extends Controller
{

    public function index()
    {
        $reservations = Reservation::orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
                               ->orderBy('created_at', 'desc')
                               ->get();

    return view('admin.reservations.index', compact('reservations'));
    }

    public function create()
    {
        $pegawais = Pegawai::all();
        return view('admin.reservations.create', compact('pegawais'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'whatsapp_number' => 'required|string|max:20',
            'purpose' => 'required|string',
            'surat_dinas' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'to_meet' => 'required|string|max:255',
            'date_confirmed' => 'required|date',
            'time_confirmed' => 'required|string',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $data = $request->all();

        // Generate ticket number
        $data['ticket_number'] = 'TKT-' . strtoupper(Str::random(8));

        // Handle file upload
        if ($request->hasFile('surat_dinas')) {
            $file = $request->file('surat_dinas');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/surat_dinas', $filename);
            $data['surat_dinas'] = $filename;
        }

        Reservation::create($data);

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Reservasi berhasil ditambahkan');
    }

    public function show(Reservation $reservation)
    {
        return view('admin.reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $pegawais = Pegawai::all();
        return view('admin.reservations.edit', compact('reservation', 'pegawais'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'whatsapp_number' => 'required|string|max:20',
            'purpose' => 'required|string',
            'surat_dinas' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'to_meet' => 'required|string|max:255',
            'date_confirmed' => 'required|date',
            'time_confirmed' => 'required|string',
            'jam_selesai' => 'nullable|string',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $data = $request->all();

        // Handle file upload
        if ($request->hasFile('surat_dinas')) {
            $file = $request->file('surat_dinas');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/surat_dinas', $filename);
            $data['surat_dinas'] = $filename;
        }

        $reservation->update($data);

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Reservasi berhasil diperbarui');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return redirect()->route('admin.reservations.index')
            ->with('success', 'Reservasi berhasil dihapus');
    }
    /**
     * Approve & Send Ticket (PDF via WhatsApp)
     */
    public function approveSend(Request $request, Reservation $reservation)
    {
        Log::info('ApproveSend method called', [
            'reservation_id' => $reservation->id,
            'request_data' => $request->all()
        ]);

        $request->validate([
            'menghadap' => 'required|string|max:255',
            'tanggal_kunjungan' => 'required|date',
            'jam_kunjungan' => 'required',
            'jam_selesai' => 'nullable|string',
        ]);

        Log::info('Validation passed');

        try {
            // Update reservation
            $reservation->update([
                'status' => 'approved',
                'to_meet' => $request->menghadap,
                'date_confirmed' => $request->tanggal_kunjungan,
                'time_confirmed' => $request->jam_kunjungan,
                'jam_selesai' => $request->jam_selesai,
            ]);

            Log::info('Reservation updated successfully', ['reservation_id' => $reservation->id]);

            // Generate PDF tiket
            Log::info('Starting PDF generation');
            $pdf = PDF::loadView('pdf.tiket', compact('reservation'));
            Log::info('PDF object created');

            // Simpan PDF di kedua lokasi - publik dan storage
            $pdfPath = storage_path('app/public/pdf/tiket_' . $reservation->ticket_number . '.pdf');
            $publicPath = public_path('storage/pdf/tiket_' . $reservation->ticket_number . '.pdf');
            
            // Pastikan direktori ada
            if (!file_exists(storage_path('app/public/pdf'))) {
                mkdir(storage_path('app/public/pdf'), 0755, true);
                Log::info('Created storage PDF directory');
            }
            if (!file_exists(public_path('storage/pdf'))) {
                mkdir(public_path('storage/pdf'), 0755, true);
                Log::info('Created public PDF directory');
            }

            $pdf->save($pdfPath);
            // $pdf->save($publicPath);
            Log::info('PDF saved successfully', ['paths' => [$pdfPath, $publicPath]]);

            // Siapkan link download PDF
            $successMsg = 'Reservasi berhasil di-approve! Silakan klik ikon tiket pada daftar untuk melihat tiket.';
            return redirect()->route('admin.reservations.index')->with('success', $successMsg);


            Log::info('Approval process completed successfully');

            return redirect()->route('admin.reservations.index')
                ->with('success', $successMsg);

        } catch (Exception $e) {
            Log::error('Error in approveSend method', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.reservations.index')
                ->with('error', 'Gagal memproses approval: ' . $e->getMessage());
        }
    }

    /**
     * Test method untuk check PDF generation
     */
    public function testPdf(Request $request)
    {
        try {
            Log::info('Testing PDF generation');
            
            // Get any reservation for testing
            $reservation = Reservation::first();
            if (!$reservation) {
                return response()->json(['error' => 'No reservation found for testing'], 404);
            }
            
            Log::info('Found reservation for testing', ['id' => $reservation->id]);
            
            // Test PDF generation
            $pdf = PDF::loadView('pdf.tiket', compact('reservation'));
            Log::info('PDF generated successfully');
            
            // Test directory creation
            $pdfDir = storage_path('app/public/pdf');
            if (!file_exists($pdfDir)) {
                mkdir($pdfDir, 0755, true);
                Log::info('Created PDF directory: ' . $pdfDir);
            }
            
            // Test saving PDF
            $pdfPath = $pdfDir . '/test_tiket.pdf';
            $pdf->save($pdfPath);
            Log::info('PDF saved successfully to: ' . $pdfPath);
            
            return response()->json([
                'success' => true,
                'message' => 'PDF test completed successfully',
                'file_path' => $pdfPath,
                'file_exists' => file_exists($pdfPath),
                'file_size' => file_exists($pdfPath) ? filesize($pdfPath) : 0
            ]);
            
        } catch (Exception $e) {
            Log::error('PDF test failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function cetakTiket($id)
    {
        $reservation = Reservation::findOrFail($id);
        $url = route('reservasi.tamu', ['id' => $reservation->id]); // arahkan ke URL dari QR

        // Generate QR Code (bisa juga dalam view)
        $qr = base64_encode(QrCode::format('png')->size(150)->generate($url));

        $pdf = Pdf::loadView('admin.reservations.tiket', compact('reservation', 'qr'));

        // Simpan file sementara untuk dikirim email
        $pdfPath = storage_path("app/public/pdf/tiket_{$reservation->kode_reservasi}.pdf");
        $pdf->save($pdfPath);

        // Kirim email (opsional)
        Mail::send('emails.tiket', ['reservation' => $reservation], function ($message) use ($reservation, $pdfPath) {
            $message->to($reservation->email)
                    ->subject('Tiket Reservasi Anda')
                    ->attach($pdfPath);
        });

        return $pdf->stream("tiket_{$reservation->kode_reservasi}.pdf");
    }

    public function tamu($id)
    {
        $reservation = \App\Models\Reservation::findOrFail($id);
        return view('admin.reservations.tiket', compact('reservation'));
    }
    
    public function lihatTiketPdf($id)
    {
        $reservation = Reservation::findOrFail($id);

        $pdf = Pdf::loadView('pdf.tiket', compact('reservation'));

        return $pdf->stream('tiket-' . $reservation->ticket_number . '.pdf'); // Stream inline PDF
    }
}