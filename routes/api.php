<?php
// routes/api.php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

use App\Http\Controllers\WhatsappWebhookController;
use App\Http\Controllers\Api\GuestController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\FeedbackController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Api\AgendaController;

Route::post('/whatsapp/webhook', [WhatsappWebhookController::class, 'handle'])
    ->withoutMiddleware('*'); // pastikan semua middleware dinonaktifkan

Route::post('/test-whatsapp', function (Request $request) {
    Log::info('Test webhook hit with data: ' . json_encode($request->all()));
    return response()->json(['status' => 'success']);
});

Route::prefix('guests')->group(function () {
    Route::post('/', [GuestController::class, 'store']); // Registrasi tamu
    Route::post('/walkin', [GuestController::class, 'storeWalkIn']); // Registrasi tamu walk-in
    Route::get('/', [GuestController::class, 'index']); // Daftar semua tamu
    Route::get('/{barcode}', [GuestController::class, 'showByBarcode']); // Cari tamu by barcode
});

Route::prefix('attendance')->group(function () {
    Route::post('/checkin', [AttendanceController::class, 'checkin']);
    Route::post('/checkout', [AttendanceController::class, 'checkout']);
});

Route::prefix('feedback')->group(function () {
    Route::post('/', [FeedbackController::class, 'store']);
    Route::get('/statistics', [FeedbackController::class, 'statistics']);
});

// Admin Routes
Route::prefix('admin')->group(function () {
    Route::get('/buku-tamu', [AdminController::class, 'bukuTamu']);
    Route::get('/buku-tamu/export', [AdminController::class, 'exportBukuTamu']);
    Route::get('/buku-tamu/{id}', [AdminController::class, 'showGuestDetail']);
    Route::get('/statistik', [AdminController::class, 'getStatistik']);
});

// Route::get('/reservations', [ReservationController::class, 'index']);
// Route::get('/reservation/{ticket_number}', [ReservationApiController::class, 'show']);
Route::post('/upload-face', [AttendanceController::class, 'uploadFace']);
Route::get('/reservasi/validasi/{ticket}', function ($ticket) {
    $reservation = \App\Models\Reservation::where('ticket_number', $ticket)->first();

    if (!$reservation) {
        return response()->json(['status' => false, 'message' => 'Tiket tidak ditemukan'], 404);
    }

    // Cari atau buat guest berdasarkan barcode
    $guest = \App\Models\Guest::where('barcode', $ticket)->first();
    
    if (!$guest) {
        // Buat guest baru jika belum ada
        $guest = \App\Models\Guest::create([
            'nama' => $reservation->name,
            'email' => $reservation->email,
            'no_hp' => $reservation->whatsapp_number,
            'instansi' => $reservation->instansi,
            'keperluan' => $reservation->purpose,
            'tanggal' => $reservation->date_confirmed,
            'jam' => $reservation->time_confirmed,
            'barcode' => $ticket,
        ]);
    }

    // Cek status check-in hari ini
    $existingCheckin = \App\Models\AttendanceLog::where('guest_id', $guest->id)
        ->whereDate('waktu_checkin', today())
        ->whereNull('waktu_checkout')
        ->first();

    $guestData = [
        'id' => $guest->id,
        'reservation_id' => $reservation->id,
        'nama' => $reservation->name,
        'instansi' => $reservation->instansi,
        'email' => $reservation->email,
        'tanggal' => $reservation->date_confirmed ?? ($reservation->created_at ? $reservation->created_at->format('Y-m-d') : null),
        'jam' => $reservation->time_confirmed ?? ($reservation->created_at ? $reservation->created_at->format('H:i') : null),
        'keperluan' => $reservation->purpose,
        'barcode' => $ticket,
    ];

    if ($existingCheckin) {
        // Sudah check-in hari ini
        return response()->json([
            'status' => false,
            'message' => 'Anda sudah terdaftar sebagai tamu aktif hari ini',
            'data' => $guestData,
            'checkin_status' => [
                'already_checkedin' => true,
                'waktu_checkin' => $existingCheckin->waktu_checkin,
                'attendance_log_id' => $existingCheckin->id,
                'can_checkout' => true
            ]
        ], 400);
    }

    return response()->json([
        'status' => true,
        'data' => $guestData,
        'checkin_status' => [
            'already_checkedin' => false,
            'can_checkin' => true
        ]
    ]);
});

Route::get('/agenda', [AgendaController::class, 'index']);