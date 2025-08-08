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

    .text-purple {
        color: #7B1FA2 !important; /* Ungu */
    }
    .border-left-purple {
        border-left: 0.25rem solid #7B1FA2 !important;
    }
    .btn-purple {
        background-color: #7B1FA2;
        color: white;
    }
    .btn-purple:hover {
        background-color: #6A1B9A;
        color: white;
    }
</style>
@endpush

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
</div>

<!-- Welcome Message -->
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card border-left-purple shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-lg font-weight-bold text-purple text-uppercase mb-1">
                            Selamat Datang, Admin Diskominfo!
                        </div>
                        <div class="text-gray-600">
                            Anda telah berhasil masuk ke panel administrasi. Kelola agenda, pegawai, dan reservasi dengan mudah.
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

<!-- Content Row -->
<div class="row">
    <!-- Total Agendas Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-purple shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-purple text-uppercase mb-1">
                            Total Agendas</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data['total_agendas'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Pegawai Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-purple shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-purple text-uppercase mb-1">
                            Total Pegawai</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data['total_pegawai'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Reservations Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-purple shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-purple text-uppercase mb-1">
                            Total Reservations</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data['total_reservations'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-ticket-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Reservations Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-purple shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-purple text-uppercase mb-1">
                            Pending Reservations</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data['pending_reservations'] }}</div>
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
<div class="row mb-3">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-purple">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <a href="{{ route('admin.agendas.create') }}" class="btn btn-purple btn-block rounded-pill py-2">
                            <i class="fas fa-plus mr-2"></i>Tambah Agenda Baru
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('admin.pegawai.create') }}" class="btn btn-purple btn-block rounded-pill py-2">
                            <i class="fas fa-user-plus mr-2"></i>Tambah Pegawai Baru
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('admin.reservations.create') }}" class="btn btn-purple btn-block rounded-pill py-2">
                            <i class="fas fa-ticket-alt mr-2"></i>Tambah Reservasi Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Recent Activities -->
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-purple">Aktivitas Terbaru</h6>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <p class="text-gray-700 font-weight-bold">Dashboard berhasil dimuat dan sistem siap digunakan.</p>
                    <small class="text-muted">Silakan gunakan menu navigasi di sebelah kiri untuk mengelola data Anda.</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
