<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AgendaCalendarController;
use App\Http\Controllers\AgendaPageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationValidationController;
use App\Http\Controllers\ReservationPublicController;
use App\Models\Reservation;
use App\Http\Controllers\HomeController;

// Admin Routes
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AgendaController as AdminAgendaController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\ReservationUserController;

Route::get('/', [AgendaPageController::class, 'index'])->name('agenda.index');
Route::get('/today', [AgendaController::class, 'agendaToday'])->name('agenda.today');
Route::get('/agenda-calendar', [AgendaCalendarController::class, 'index'])->name('agenda.calendar');
Route::get('/api/agenda-events', [AgendaCalendarController::class, 'getEvents'])->name('api.agenda.events');
Route::get('/reservasi', [ReservationPublicController::class, 'create'])->name('reservasi.create');
Route::post('/reservasi', [ReservationPublicController::class, 'store'])->name('reservasi.store');
Route::get('/reservasi/lihat-tiket/{id}', [\App\Http\Controllers\Admin\ReservationController::class, 'lihatTiketPdf'])->name('reservasi.lihat-tiket');
Route::get('/', [HomeController::class, 'index']);
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
Route::get('/cari-tiket', [ReservationUserController::class, 'search'])->name('search.ticket');
Route::get('/reservation/{ticket_number}/pdf', [ReservationUserController::class, 'downloadPdf'])->name('reservation.pdf');


Route::get('/reservations/{id}/ticket/download', [ReservationController::class, 'downloadTicket'])
    ->name('reservations.ticket.download');

Route::get('/reservasi/validasi/{ticket_number}', [ReservationValidationController::class, 'show'])
    ->name('reservation.validation.show');

Route::post('/reservasi/validasi/{ticket_number}/checkin', [ReservationValidationController::class, 'checkIn'])
    ->name('reservation.validation.checkin');

Route::get('/agenda-page', [\App\Http\Controllers\AgendaPageController::class, 'index'])->name('agenda.page');
    // Route::post('/whatsapp/webhook', [\App\Http\Controllers\WhatsappWebhookController::class, 'handle']);

Route::get('/tes-tiket/{ticket}', function ($ticket) {
    $reservation = Reservation::where('ticket_number', $ticket)->firstOrFail();
    return view('pdf.tiket', compact('reservation'));
    });

Route::get('/download-tiket/{ticket}', function ($ticket) {
    $reservation = Reservation::where('ticket_number', $ticket)->firstOrFail();
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.tiket', compact('reservation'));
    return $pdf->download('tiket-' . $ticket . '.pdf');
    });

// Test route for feedback debugging
Route::get('/test-feedback', function () {
    $feedbacks = App\Models\Feedback::with('guest')->get();
    $count = App\Models\Feedback::count();
    
    return response()->json([
        'count' => $count,
        'feedbacks' => $feedbacks,
        'distribution' => [
            'rating_1' => App\Models\Feedback::where('rating', 1)->count(),
            'rating_2' => App\Models\Feedback::where('rating', 2)->count(),
            'rating_3' => App\Models\Feedback::where('rating', 3)->count(),
            'rating_4' => App\Models\Feedback::where('rating', 4)->count(),
            'rating_5' => App\Models\Feedback::where('rating', 5)->count(),
        ],
        'message' => 'Test feedback data from database'
    ]);
});

// Admin Routes
Route::prefix('admin')->middleware(['web'])->group(function () {
    // Auth Routes
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('login', [AuthController::class, 'login'])->name('admin.login.submit');
    Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Protected Admin Routes
    // Route::middleware('auth')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Agendas
        Route::resource('agendas', AdminAgendaController::class, [
            'as' => 'admin'
        ]);

        // Pegawai
        Route::resource('pegawai', PegawaiController::class, [
            'as' => 'admin'
        ]);

        // Reservations
        Route::resource('reservations', AdminReservationController::class, [
            'as' => 'admin'
        ]);
        // Test PDF generation
        Route::get('test-pdf', [AdminReservationController::class, 'testPdf'])->name('admin.test-pdf');
        // Approve & Send Ticket
        Route::post('reservations/{reservation}/approve-send', [AdminReservationController::class, 'approveSend'])
            ->name('admin.reservations.approveSend');

        // Reject Reservation
        Route::put('reservations/{reservation}/reject', [AdminReservationController::class, 'reject'])
            ->name('admin.reservations.reject');

        
        // Buku Tamu
        Route::get('buku-tamu', [AdminController::class, 'bukuTamu'])->name('admin.buku-tamu');
        Route::get('buku-tamu/export', [AdminController::class, 'exportBukuTamu'])->name('admin.buku-tamu.export');
        Route::get('buku-tamu/export-excel', [AdminController::class, 'exportBukuTamuExcel'])->name('admin.buku-tamu.export-excel');
        Route::get('buku-tamu/export-pdf', [AdminController::class, 'exportBukuTamuPdf'])->name('admin.buku-tamu.export-pdf');
        Route::get('buku-tamu/statistik', [AdminController::class, 'getStatistik'])->name('admin.buku-tamu.statistik');
        Route::get('buku-tamu/{id}', [AdminController::class, 'showGuestDetail'])->name('admin.buku-tamu.detail');
    });

// });

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('reservation/cetak-tiket/{id}', [ReservationController::class, 'cetakTiket'])->name('reservation.cetak-tiket');
});

Route::get('/admin/reservation/cetak-tiket/{id}', [ReservationController::class, 'cetakTiket'])->name('admin.reservations.print');

Route::get('/reservasi/tamu/{id}', [ReservationController::class, 'tamu'])->name('reservasi.tamu');
Route::get('admin/reservation/cetak-tiket/{id}', [ReservationController::class, 'tamu'])->name('admin.reservation.tamu');

Route::get('/admin/reservations/{id}/download-ticket', [ReservationController::class, 'downloadTicket'])->name('admin.reservations.download-ticket');