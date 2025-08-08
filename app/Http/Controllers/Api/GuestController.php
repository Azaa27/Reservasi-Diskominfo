<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guest;

class GuestController extends Controller
{
    public function index()
    {
        $guests = Guest::all();
        return response()->json(['status' => 'success', 'data' => $guests]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'email' => 'nullable|email',
            'no_hp' => 'nullable',
            'instansi' => 'nullable',
            'barcode' => 'required|unique:guests,barcode',
            'foto_wajah' => 'nullable|string',
            'ak'
        ]);
        $guest = Guest::create($validated);
        return response()->json(['status' => 'success', 'data' => $guest]);
    }

    public function storeWalkIn(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama' => 'required',
                'email' => 'required|email',
                'no_hp' => 'nullable',
                'instansi' => 'nullable',
                'keperluan' => 'required',
                'barcode' => 'required|unique:guests,barcode',
            ]);

            // Buat guest walk-in
            $guest = Guest::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'] ?? null,
                'instansi' => $validated['instansi'] ?? null,
                'barcode' => $validated['barcode'],
            ]);

            // Buat reservasi dummy untuk walk-in guest (dengan field minimal yang pasti ada)
            $reservation = \App\Models\Reservation::create([
                'name' => $validated['nama'],
                'email' => $validated['email'],
                'purpose' => $validated['keperluan'],
                'surat_dinas' => 'walk-in', // Required field, set sebagai walk-in
                'ticket_number' => $validated['barcode'],
                'whatsapp_number' => $validated['no_hp'] ?? '',
                'instansi' => $validated['instansi'] ?? '',
                'status' => 'approved', // Walk-in langsung approved
                'date_confirmed' => now()->format('Y-m-d'),
                'time_confirmed' => now()->format('H:i:s'),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Walk-in guest berhasil didaftarkan',
                'data' => [
                    'guest' => $guest,
                    'reservation' => $reservation,
                    'barcode' => $validated['barcode']
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            \Log::error('Walk-in registration error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Gagal mendaftarkan tamu walk-in: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function showByBarcode($barcode)
    {
        $guest = Guest::where('barcode', $barcode)->first();
        if (!$guest) return response()->json(['status' => 'error', 'message' => 'Tamu tidak ditemukan'], 404);
        return response()->json(['status' => 'success', 'data' => $guest]);
    }
}
