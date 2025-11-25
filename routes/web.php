<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AgendaController;
use App\Http\Controllers\{
    AgendaCalendarController,
    AgendaPageController,
    ReservationValidationController,
    ReservationPublicController,
    ReservationUserController,
    FeedbackController,
    HomeController,
    PinjamanController
};
use App\Models\Reservation;

// Admin Controllers
use App\Http\Controllers\Admin\{
    AuthController,
    DashboardController,
    AgendaController as AdminAgendaController,
    PegawaiController,
    ReservationController as AdminReservationController,
    AdminController,
    ReservationController,
    PinjamanAdminController
};

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
Route::get('/today', [AgendaController::class, 'agendaToday'])->name('agenda.today');
Route::get('/agenda-calendar', [AgendaCalendarController::class, 'index'])->name('agenda.calendar');
Route::get('/api/agenda-events', [AgendaCalendarController::class, 'getEvents'])->name('api.agenda.events');
Route::get('/agenda-page', [AgendaPageController::class, 'index'])->name('agenda.page');

// Agenda 
Route::prefix('agenda')->group(function () {
    Route::get('/', [AgendaController::class, 'index']);   // semua agenda
    Route::get('/upcoming', [AgendaController::class, 'upcoming']); // agenda mendatang
});

// Reservasi
Route::prefix('reservasi')->group(function () {
    Route::get('/', [ReservationPublicController::class, 'create'])->name('reservasi.create');
    Route::post('/', [ReservationPublicController::class, 'store'])->name('reservasi.store');
    Route::get('/lihat-tiket/{id}', [AdminReservationController::class, 'lihatTiketPdf'])->name('reservasi.lihat-tiket');
    Route::get('/validasi/{ticket_number}', [ReservationValidationController::class, 'show'])->name('reservation.validation.show');
    Route::get('/tamu/{id}', [ReservationController::class, 'tamu'])->name('reservasi.tamu');
});

// Pinjaman
Route::get('/pinjaman/create', [PinjamanController::class, 'create'])->name('pinjaman.create');
Route::post('/pinjaman/store', [PinjamanController::class, 'store'])->name('pinjaman.store');

// Search & Download Ticket (User)
Route::get('/cari-tiket', [ReservationUserController::class, 'search'])->name('search.ticket');
Route::get('/reservation/{ticket_number}/pdf', [ReservationUserController::class, 'downloadPdf'])->name('reservation.pdf');

// Test tiket
Route::get('/tes-tiket/{ticket}', function ($ticket) {
    $reservation = Reservation::where('ticket_number', $ticket)->firstOrFail();
    return view('pdf.tiket', compact('reservation'));
});
Route::get('/download-tiket/{ticket}', function ($ticket) {
    $reservation = Reservation::where('ticket_number', $ticket)->firstOrFail();
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.tiket', compact('reservation'));
    return $pdf->download('tiket-' . $ticket . '.pdf');
});

// Feedback
Route::prefix('feedback')->group(function () {
    Route::get('/', [FeedbackController::class, 'searchPage'])->name('feedback.searchPage');
    Route::get('/search', [FeedbackController::class, 'searchGuest'])->name('feedback.searchGuest');
    Route::post('/store', [FeedbackController::class, 'store'])->name('feedback.store');
});

// Test feedback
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

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    // Auth (tanpa auth middleware, biar bisa diakses sebelum login)
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('login', [AuthController::class, 'login'])->name('admin.login.submit');
    Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Route yang butuh login
    Route::middleware(['auth'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Agendas
        Route::resource('agendas', AdminAgendaController::class, ['as' => 'admin']);
        Route::get('/reservasi/lihat-tiket/{id}', [ReservationController::class, 'lihatTiketPdf'])
            ->name('reservasi.lihat-tiket');

        // Pegawai
        Route::resource('pegawai', PegawaiController::class, ['as' => 'admin']);

        // Reservations
        Route::resource('reservations', AdminReservationController::class, ['as' => 'admin']);
        Route::post('reservations/{reservation}/approve-send', [AdminReservationController::class, 'approveSend'])->name('admin.reservations.approveSend');
        Route::put('reservations/{reservation}/reject', [AdminReservationController::class, 'reject'])->name('admin.reservations.reject');

        // Loans (Peminjaman)
        Route::resource('loans', PinjamanAdminController::class, ['as' => 'admin']);
        Route::post('loans/{loan}/approve', [PinjamanAdminController::class, 'approve'])->name('admin.loans.approve');
        Route::put('loans/{loan}/reject', [PinjamanAdminController::class, 'reject'])->name('admin.loans.reject');
        Route::get('loans/{loan}/cetak-tiket', [PinjamanAdminController::class, 'cetakTiket'])->name('admin.loans.cetak-tiket');

        // Cetak & Download Ticket
        Route::get('reservation/cetak-tiket/{id}', [ReservationController::class, 'cetakTiket'])->name('admin.reservation.cetak-tiket');
        Route::get('reservations/{id}/download-ticket', [ReservationController::class, 'downloadTicket'])->name('admin.reservations.download-ticket');

        // Buku Tamu
        Route::get('buku-tamu', [AdminController::class, 'bukuTamu'])->name('admin.buku-tamu');
        Route::get('buku-tamu/export', [AdminController::class, 'exportBukuTamu'])->name('admin.buku-tamu.export');
        Route::get('buku-tamu/export-excel', [AdminController::class, 'exportBukuTamuExcel'])->name('admin.buku-tamu.export-excel');
        Route::get('buku-tamu/export-pdf', [AdminController::class, 'exportBukuTamuPdf'])->name('admin.buku-tamu.export-pdf');
        Route::get('buku-tamu/statistik', [AdminController::class, 'getStatistik'])->name('admin.buku-tamu.statistik');
        Route::get('buku-tamu/{id}', [AdminController::class, 'detailTamu'])->name('admin.buku-tamu.detail');

        // Checkin & Checkout (wajib login)
    Route::post('/reservation/{ticket_number}/checkin', [ReservationValidationController::class, 'checkIn'])
        ->name('reservation.validation.checkin');
    Route::post('/reservation/{ticket_number}/checkout', [AdminController::class, 'validateCheckout'])
        ->name('reservation.validation.checkout');

        // Scan Qr
        Route::get('/admin/scan', function () {
            return view('admin.scan');
        })->name('admin.scan');

    });
});