@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
@if (session('success'))
<div id="auth-alert" data-type="success" data-message="{{ session('success') }}" style="display:none;"></div>
@endif

@push('styles')
<style>
    .card .h5 {
        font-size: 1.25rem;
    }

    .card .text-xs {
        font-size: 0.75rem;
        letter-spacing: 0.05em;
    }

    .border-left-blue {
        border-left: 0.25rem solid #334eac !important;
    }

    .btn-blue {
        border: 2px solid #334eac;
        color: #334eac;
    }

    .btn-blue:hover {
        background-color: #334eac;
        color: white;
    }

    .quick-action .card-header {
        background: #334eac;
    }

    .quick-action .card-body {
        padding: 40px;
    }

    .aktivitas .card-header {
        background: #334eac;
    }

</style>
@endpush

<!-- Welcome Message -->
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card border-left-blue shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-lg font-weight-bold text-blue text-uppercase mb-1">
                            Selamat Datang, Admin Diskominfo!
                        </div>
                        <div class="text-gray-600">
                            Anda telah berhasil masuk ke panel administrasi. Kelola reservasi dengan mudah.
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-shield fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Layout -->
<div class="row">
    <!-- Kiri: Statistik + Quick Actions -->
    <div class="col-lg-5">
        <div class="row">
            <!-- Total Reservations Card -->
            <div class="col-xl-6 col-md-6 mb-4">
                <div class="card shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-blue text-uppercase mb-1">
                                    Jumlah Reservations
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $data['total_reservations'] }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-ticket-alt fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Reservations Card -->
            <div class="col-xl-6 col-md-6 mb-4">
                <div class="card shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-blue text-uppercase mb-1">
                                    Pending Reservations
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $data['pending_reservations'] }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card shadow mb-4 quick-action">
            <div class="card-header py-2">
                <h6 class="m-0 font-weight-bold" style="color: #fff;">Quick Actions</h6>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <a href="{{ route('admin.reservations.create') }}"
                            class="btn btn-blue btn-block rounded-pill py-2">
                            <i class="fas fa-ticket-alt mr-2"></i>Tambah Reservasi
                        </a>
                    </div>

                    <div class="col-md-6 mb-2">
                        <a href="{{ route('admin.loans.create') }}" class="btn btn-blue btn-block rounded-pill py-2">
                            <i class="fas fa-archive"></i>Tambah Pinjaman
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Kanan: Aktivitas Terbaru -->
    <div class="col-lg-7 d-flex aktivitas">
        <div class="card shadow mb-4 flex-grow-1">
            <div class="card-header py-3" style="background: #334eac;">
                <h6 class="m-0 font-weight-bold" style="color: #fff;">Aktivitas Terbaru</h6>
            </div>
            <div class="card-body text-center">
                @if($aktivitas->isEmpty())
                <p class="text-gray-700 font-weight-bold">
                    Dashboard berhasil dimuat dan sistem siap digunakan.
                </p>
                <small class="text-muted">
                    Silakan gunakan menu navigasi di sebelah kiri untuk mengelola data Anda.
                </small>
                @else
                <ul class="list-group list-group-flush text-left">
                    @foreach($aktivitas as $log)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $log->guest->nama }}</strong><br>
                            <small class="text-muted">
                                @if($log->waktu_checkout)
                                Check-out pada : {{ \Carbon\Carbon::parse($log->waktu_checkout)->format('d M Y H:i') }}
                                @else
                                Check-in pada : {{ \Carbon\Carbon::parse($log->created_at)->format('d M Y H:i') }}
                                @endif
                            </small>
                        </div>
                        @if($log->waktu_checkout)
                        <span class="badge badge-danger">Check-out</span>
                        @else
                        <span class="badge badge-success">Check-in</span>
                        @endif
                    </li>
                    @endforeach
                </ul>

                @endif
            </div>
        </div>
    </div>


</div>
@endsection
