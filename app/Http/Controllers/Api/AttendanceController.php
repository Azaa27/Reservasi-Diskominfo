<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AttendanceLog;
use App\Models\Guest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    public function checkin(Request $request)
    {
        try {
            Log::info('Checkin request:', $request->all());
            
            // Handle JSON input manually if needed
            if (!$request->has('barcode') && $request->getContentType() === 'json') {
                $jsonData = json_decode($request->getContent(), true);
                if ($jsonData && is_array($jsonData)) {
                    $request->merge($jsonData);
                    Log::info('Merged JSON data:', $jsonData);
                }
            }

            // Validation with better error handling
            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'barcode' => 'required|string',
                'photo_path' => 'nullable|string',
                'foto_wajah' => 'nullable|string',
                'force_checkin' => 'nullable|boolean'
            ]);

            if ($validator->fails()) {
                Log::error('Validation failed:', ['errors' => $validator->errors()->toArray(), 'input' => $request->all()]);
                return response()->json([
                    'status' => false, 
                    'message' => 'Validation failed', 
                    'errors' => $validator->errors()
                ], 422);
            }

            $barcode = $request->input('barcode');
            $fotoWajah = $request->input('photo_path') ?? $request->input('foto_wajah', null); // Photo path from upload
            $forceCheckin = $request->input('force_checkin', false);
            Log::info('Looking for guest with barcode:', ['barcode' => $barcode, 'foto_path' => $fotoWajah, 'force_checkin' => $forceCheckin]);

            // Cari guest berdasarkan barcode (bisa dari reservasi atau walk-in)
            $guest = Guest::where('barcode', $barcode)->first();

            if (!$guest) {
                // Cari dari reservasi jika guest belum ada
                $reservation = \App\Models\Reservation::where('ticket_number', $barcode)->first();
                
                if (!$reservation) {
                    Log::warning('Guest and reservation not found:', ['barcode' => $barcode]);
                    return response()->json(['status' => false, 'message' => 'Tamu tidak ditemukan'], 404);
                }

                // Buat guest baru dari data reservasi
                $guest = Guest::create([
                    'nama' => $reservation->name,
                    'email' => $reservation->email,
                    'no_hp' => $reservation->whatsapp_number ?? '',
                    'instansi' => $reservation->instansi ?? '',
                    'keperluan' => $reservation->purpose ?? '',
                    'tanggal' => $reservation->date_confirmed ?? now()->toDateString(),
                    'jam' => $reservation->time_confirmed ?? now()->toTimeString(),
                    'barcode' => $barcode,
                    'foto_wajah' => $fotoWajah // Use uploaded photo path
                ]);
                
                Log::info('Guest created from reservation:', ['guest_id' => $guest->id, 'photo_path' => $fotoWajah]);
            } else {
                // Update guest dengan data terbaru dari reservasi
                $reservation = \App\Models\Reservation::where('ticket_number', $barcode)->first();
                
                $updateData = ['foto_wajah' => $fotoWajah];
                
                // Jika ada reservasi, update data guest dengan data reservasi terbaru
                if ($reservation) {
                    $updateData = array_merge($updateData, [
                        'nama' => $reservation->name,
                        'email' => $reservation->email,
                        'no_hp' => $reservation->whatsapp_number ?? $guest->no_hp,
                        'instansi' => $reservation->instansi ?? $guest->instansi,
                        'keperluan' => $reservation->purpose ?? $guest->keperluan,
                        'tanggal' => $reservation->date_confirmed ?? $guest->tanggal,
                        'jam' => $reservation->time_confirmed ?? $guest->jam,
                    ]);
                }
                
                if ($fotoWajah || $reservation) {
                    $guest->update($updateData);
                    Log::info('Guest updated:', ['guest_id' => $guest->id, 'updated_fields' => array_keys($updateData)]);
                }
            }

            // Cari reservation_id untuk attendance log
            $reservation = \App\Models\Reservation::where('ticket_number', $barcode)->first();
            $reservationId = $reservation ? $reservation->id : null;

            // Cek apakah sudah check-in hari ini (hanya jika tidak force)
            $existingCheckin = AttendanceLog::where('guest_id', $guest->id)
                ->whereDate('waktu_checkin', today())
                ->whereNull('waktu_checkout')
                ->first();

            Log::info('Checking existing checkin:', ['guest_id' => $guest->id, 'existing' => $existingCheckin ? 'found' : 'not found']);

            // Jika ada existing checkin dan tidak force, berarti ada masalah di frontend validation
            if ($existingCheckin && !$forceCheckin) {
                Log::warning('Unexpected: Guest has existing checkin but passed frontend validation:', ['attendance_log_id' => $existingCheckin->id]);
                return response()->json([
                    'status' => false,
                    'message' => 'Terjadi kesalahan validasi. Silakan scan ulang barcode Anda.'
                ], 400);
            }

            // Buat attendance log
            try {
                Log::info('Creating attendance log:', [
                    'guest_id' => $guest->id,
                    'reservation_id' => $reservationId,
                    'foto_wajah' => $fotoWajah,
                    'status' => 'hadir'
                ]);
                
                $attendanceLog = AttendanceLog::create([
                    'guest_id' => $guest->id,
                    'reservation_id' => $reservationId,
                    'waktu_checkin' => now(),
                    'foto_wajah' => $fotoWajah, // Use uploaded photo path
                    'status' => 'hadir'
                ]);
                
                Log::info('Attendance log created successfully:', ['attendance_log_id' => $attendanceLog->id]);
            } catch (\Exception $e) {
                Log::error('Failed to create attendance log:', [
                    'error' => $e->getMessage(),
                    'guest_id' => $guest->id,
                    'reservation_id' => $reservationId,
                    'foto_wajah' => $fotoWajah
                ]);
                
                return response()->json([
                    'status' => false,
                    'message' => 'Gagal membuat log kehadiran: ' . $e->getMessage()
                ], 500);
            }

            return response()->json([
                'status' => true,
                'message' => 'Check-in berhasil',
                'data' => [
                    'guest_id' => $guest->id,
                    'reservation_id' => $reservationId,
                    'guest' => $guest,
                    'name' => $guest->nama,
                    'waktu_checkin' => now()->format('Y-m-d H:i:s'),
                    'attendance_log_id' => $attendanceLog->id,
                    'barcode' => $barcode
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Checkin error:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'status' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkout(Request $request)
    {
        try {
            Log::info('Checkout request:', $request->all());
            
            $validated = $request->validate([
                'barcode' => 'required|string',
            ]);

            $barcode = $validated['barcode'];

            // Cari guest berdasarkan barcode
            $guest = Guest::where('barcode', $barcode)->first();
            
            if (!$guest) {
                Log::warning('Guest not found for barcode:', ['barcode' => $barcode]);
                return response()->json([
                    'status' => false, 
                    'message' => 'Tamu tidak ditemukan'
                ], 200); // Return 200 but with status false
            }

            // Cari attendance log yang belum checkout
            $log = AttendanceLog::where('guest_id', $guest->id)
                               ->whereNull('waktu_checkout')
                               ->latest()
                               ->first();

            if (!$log) {
                Log::warning('No active checkin found for guest:', ['guest_id' => $guest->id, 'barcode' => $barcode]);
                return response()->json([
                    'status' => false, 
                    'message' => 'Tidak ada check-in aktif untuk checkout'
                ], 200); // Return 200 but with status false
            }

            // Update checkout time
            $log->update([
                'waktu_checkout' => now(), 
                'status' => 'pulang'
            ]);
            
            Log::info('Checkout successful:', [
                'guest_id' => $guest->id, 
                'attendance_log_id' => $log->id,
                'barcode' => $barcode,
                'waktu_checkout' => $log->waktu_checkout
            ]);

            return response()->json([
                'status' => true, 
                'message' => 'Check-out berhasil',
                'data' => [
                    'guest_id' => $guest->id,
                    'guest' => $guest,
                    'attendance_log_id' => $log->id,
                    'waktu_checkout' => $log->waktu_checkout->format('Y-m-d H:i:s'),
                    'barcode' => $barcode
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Checkout error:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'barcode' => $request->input('barcode')
            ]);
            return response()->json([
                'status' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function uploadFace(Request $request)
    {
        try {
            Log::info('Upload face request:', $request->all());

            // Simplified validation - just check if required fields exist
            if (!$request->has('barcode')) {
                return response()->json(['status' => false, 'message' => 'Barcode required'], 400);
            }

            $barcode = $request->input('barcode');
            $reservation = \App\Models\Reservation::where('ticket_number', $barcode)->first();

            if (!$reservation) {
                return response()->json(['status' => false, 'message' => 'Reservasi tidak ditemukan'], 404);
            }

            $path = null;

            // Handle file upload (multipart)
            if ($request->hasFile('foto_wajah')) {
                $file = $request->file('foto_wajah');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('faces', $filename, 'public');
            }
            // Handle base64 photo (JSON)
            elseif ($request->has('photo')) {
                $base64Photo = $request->input('photo');
                $guestId = $reservation->id; // Use reservation ID as guest identifier
                $path = $this->savePhotoAsFile($base64Photo, $guestId);
            }
            else {
                return response()->json(['status' => false, 'message' => 'Foto wajah or photo required'], 400);
            }

            if (!$path) {
                return response()->json(['status' => false, 'message' => 'Failed to save photo'], 500);
            }

            Log::info('File stored at:', ['path' => $path]);

            return response()->json([
                'status' => true,
                'message' => 'Upload berhasil',
                'data' => [
                    'path' => $path,
                    'url' => asset('storage/' . $path),
                    'reservation' => $reservation->name
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Upload face error:', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'status' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save base64 photo as file and return the file path
     */
    private function savePhotoAsFile($base64Photo, $guestId)
    {
        try {
            // Extract base64 data
            if (preg_match('/^data:image\/(\w+);base64,/', $base64Photo, $type)) {
                $base64Photo = substr($base64Photo, strpos($base64Photo, ',') + 1);
                $type = strtolower($type[1]); // jpg, png, gif
                
                if (!in_array($type, ['jpg', 'jpeg', 'png'])) {
                    throw new \Exception('Invalid image type');
                }
            } else {
                throw new \Exception('Invalid base64 format');
            }

            $base64Photo = str_replace(' ', '+', $base64Photo);
            $imageData = base64_decode($base64Photo);
            
            if ($imageData === false) {
                throw new \Exception('Base64 decode failed');
            }

            // Create filename
            $fileName = 'guest_' . $guestId . '_' . time() . '.' . $type;
            $filePath = 'photos/' . $fileName;
            
            // Save to storage
            Storage::disk('public')->put($filePath, $imageData);
            
            return $filePath;
        } catch (\Exception $e) {
            Log::error('Error saving photo:', ['error' => $e->getMessage()]);
            return null;
        }
    }
}
