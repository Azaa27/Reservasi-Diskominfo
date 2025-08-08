@extends('admin.layouts.app')

@section('title', 'Detail Tamu')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Tamu</h1>
            <p class="text-gray-600 mb-0">Informasi lengkap tamu dan riwayat kunjungan</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.buku-tamu') }}">Buku Tamu</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Guest Information Card -->
        <div class="col-lg-8">
            <div class="card modern-info-card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-circle fa-2x text-primary mr-3"></i>
                        <div>
                            <h5 class="font-weight-bold mb-0">Informasi Tamu</h5>
                            <small class="text-muted">Data lengkap tamu yang terdaftar</small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center mb-4">
                                @if($guest->foto_wajah)
                                    <img src="{{ asset('storage/' . $guest->foto_wajah) }}" alt="Foto Tamu" class="img-fluid rounded-circle shadow" style="width: 150px; height: 150px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto shadow" style="width: 150px; height: 150px;">
                                        <i class="fas fa-user-circle text-muted" style="font-size: 4rem;"></i>
                                    </div>
                                @endif
                                <h5 class="font-weight-bold mt-3 mb-1">{{ $guest->nama }}</h5>
                                <p class="text-muted mb-0">{{ $guest->instansi }}</p>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-item mb-3">
                                        <label class="font-weight-bold text-primary">
                                            <i class="fas fa-envelope mr-2"></i>Email
                                        </label>
                                        <p class="mb-0">{{ $guest->email }}</p>
                                    </div>
                                    <div class="info-item mb-3">
                                        <label class="font-weight-bold text-primary">
                                            <i class="fas fa-phone mr-2"></i>No HP
                                        </label>
                                        <p class="mb-0">{{ $guest->no_hp }}</p>
                                    </div>
                                    <div class="info-item mb-3">
                                        <label class="font-weight-bold text-primary">
                                            <i class="fas fa-building mr-2"></i>Instansi
                                        </label>
                                        <p class="mb-0">{{ $guest->instansi }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item mb-3">
                                        <label class="font-weight-bold text-primary">
                                            <i class="fas fa-clipboard-list mr-2"></i>Keperluan
                                        </label>
                                        <p class="mb-0">{{ $guest->keperluan }}</p>
                                    </div>
                                    <div class="info-item mb-3">
                                        <label class="font-weight-bold text-primary">
                                            <i class="fas fa-calendar mr-2"></i>Tanggal Kunjungan
                                        </label>
                                        <p class="mb-0">{{ $guest->tanggal }} - {{ $guest->jam }}</p>
                                    </div>
                                    <div class="info-item mb-3">
                                        <label class="font-weight-bold text-primary">
                                            <i class="fas fa-qrcode mr-2"></i>Barcode
                                        </label>
                                        <p class="mb-0"><code>{{ $guest->barcode }}</code></p>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3 pt-3 border-top">
                                <div class="info-item">
                                    <label class="font-weight-bold text-primary">
                                        <i class="fas fa-clock mr-2"></i>Terdaftar
                                    </label>
                                    <p class="mb-0">{{ $guest->created_at->format('d F Y, H:i') }} WIB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="col-lg-4">
            <div class="row">
                <div class="col-12">
                    <div class="card modern-stat-card mb-4">
                        <div class="card-body text-center">
                            <i class="fas fa-history modern-stat-icon"></i>
                            <h3 class="font-weight-bold">{{ $guest->attendanceLogs->count() }}</h3>
                            <p class="mb-0">Total Kunjungan</p>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card mb-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-star modern-stat-icon"></i>
                            <h3 class="font-weight-bold">{{ $guest->feedbacks->count() }}</h3>
                            <p class="mb-0">Feedback Diberikan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance History -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-history fa-lg text-primary mr-3"></i>
                        <div>
                            <h5 class="font-weight-bold mb-0">Riwayat Kehadiran</h5>
                            <small class="text-muted">Catatan check-in dan check-out tamu</small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($guest->attendanceLogs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered table-striped admin-table">
                                <thead>
                                    <tr>
                                        <th><i class="fas fa-calendar-day mr-2"></i>Tanggal</th>
                                        <th><i class="fas fa-sign-in-alt mr-2"></i>Check-in</th>
                                        <th><i class="fas fa-sign-out-alt mr-2"></i>Check-out</th>
                                        <th><i class="fas fa-info-circle mr-2"></i>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($guest->attendanceLogs as $log)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-calendar text-primary mr-2"></i>
                                                {{ $log->created_at->format('d M Y') }}
                                            </div>
                                        </td>
                                        <td>
                                            @if($log->waktu_checkin)
                                                <span class="badge badge-success px-3 py-2">
                                                    <i class="fas fa-check mr-1"></i>
                                                    {{ \Carbon\Carbon::parse($log->waktu_checkin)->format('H:i') }}
                                                </span>
                                            @else
                                                <span class="badge badge-secondary px-3 py-2">
                                                    <i class="fas fa-minus mr-1"></i>
                                                    Belum
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($log->waktu_checkout)
                                                <span class="badge badge-info px-3 py-2">
                                                    <i class="fas fa-check mr-1"></i>
                                                    {{ \Carbon\Carbon::parse($log->waktu_checkout)->format('H:i') }}
                                                </span>
                                            @else
                                                <span class="badge badge-warning px-3 py-2">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    Belum
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($log->status == 'pulang')
                                                <span class="badge badge-info px-3 py-2">
                                                    <i class="fas fa-check-circle mr-1"></i>
                                                    Selesai
                                                </span>
                                            @elseif($log->status == 'hadir')
                                                <span class="badge badge-success px-3 py-2">
                                                    <i class="fas fa-user-check mr-1"></i>
                                                    Check-in
                                                </span>
                                            @else
                                                <span class="badge badge-secondary px-3 py-2">
                                                    <i class="fas fa-hourglass-half mr-1"></i>
                                                    Belum Check-in
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-history text-muted mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
                            <h5 class="text-muted">Belum ada riwayat kehadiran</h5>
                            <p class="text-muted">Tamu belum pernah melakukan check-in</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback Section -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-comments fa-lg text-primary mr-3"></i>
                        <div>
                            <h5 class="font-weight-bold mb-0">Feedback & Ulasan</h5>
                            <small class="text-muted">Masukan dan penilaian dari tamu</small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($guest->feedbacks->count() > 0)
                        <div class="row">
                            @foreach($guest->feedbacks as $feedback)
                            <div class="col-md-6 mb-4">
                                <div class="feedback-card border rounded p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div class="star-rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $feedback->rating)
                                                    <i class="fas fa-star text-warning"></i>
                                                @else
                                                    <i class="far fa-star text-muted"></i>
                                                @endif
                                            @endfor
                                            <span class="ml-2 font-weight-bold">{{ $feedback->rating }}/5</span>
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-clock mr-1"></i>
                                            {{ $feedback->created_at->format('d M Y, H:i') }}
                                        </small>
                                    </div>
                                    @if($feedback->feedback_text)
                                        <div class="feedback-text">
                                            <i class="fas fa-quote-left text-muted mr-2"></i>
                                            <em>{{ $feedback->feedback_text }}</em>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-comment-slash text-muted mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
                            <h5 class="text-muted">Belum ada feedback</h5>
                            <p class="text-muted">Tamu belum memberikan feedback atau ulasan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('admin.buku-tamu') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Buku Tamu
                </a>
                <div>
                    <button class="btn btn-primary mr-2">
                        <i class="fas fa-print mr-2"></i>
                        Cetak Detail
                    </button>
                    <button class="btn btn-success">
                        <i class="fas fa-download mr-2"></i>
                        Export PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .info-item {
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 0.75rem;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-item label {
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
        display: block;
    }

    .info-item p {
        font-size: 1rem;
        color: var(--text-primary);
    }

    .feedback-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0 !important;
        transition: all 0.3s ease;
    }

    .feedback-card:hover {
        background: #ffffff;
        box-shadow: var(--shadow);
        transform: translateY(-2px);
    }

    .star-rating {
        font-size: 1.1rem;
    }

    .feedback-text {
        background: #ffffff;
        border-radius: 0.5rem;
        padding: 1rem;
        border-left: 4px solid var(--primary-color);
        font-style: italic;
    }

    .table-hover tbody tr:hover {
        background-color: #f8fafc;
    }

    .badge {
        font-size: 0.85rem;
        padding: 0.5rem 0.75rem;
        border-radius: 0.375rem;
        font-weight: 500;
    }

    .btn {
        border-radius: 0.5rem;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border: none;
    }

    .btn-primary:hover {
        box-shadow: 0 8px 25px rgba(79, 70, 229, 0.3);
    }

    .btn-success {
        background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
        border: none;
    }

    .btn-success:hover {
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
    }

    .modern-info-card {
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        border-left: 4px solid var(--primary-color);
    }

    .modern-stat-card {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
    }

    .modern-stat-card .card-body {
        padding: 2rem;
    }

    .modern-stat-icon {
        font-size: 3rem;
        opacity: 0.7;
        margin-bottom: 1rem;
    }

    .card-header {
        background: linear-gradient(135deg, var(--light-gray) 0%, #ffffff 100%);
        border-bottom: 1px solid var(--border-color);
        border-radius: 0.75rem 0.75rem 0 0 !important;
        padding: 1.5rem;
    }

    .table th {
        background: var(--light-gray);
        border: none;
        font-weight: 600;
        color: var(--text-primary);
        padding: 1rem;
        font-size: 0.9rem;
    }

    .table td {
        border: none;
        border-bottom: 1px solid var(--border-color);
        padding: 1rem;
        vertical-align: middle;
    }

    code {
        background: #f1f5f9;
        color: var(--primary-color);
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.9rem;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem;
        }
        
        .card {
            margin-bottom: 1rem;
        }
        
        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 1rem;
        }
        
        .modern-stat-card .card-body {
            padding: 1.5rem;
        }
    }
</style>
@endpush
