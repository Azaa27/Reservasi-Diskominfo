<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <!-- Sidebar Toggle (Topbar) -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/admin/dashboard') }}">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="topbar-logo">
        </div>
    </a>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">

        <!-- Nav Item - Alerts -->
        @if ($pendingReservations> 0)
        <!-- Nav Item - Alerts -->
        <li class="nav-item dropdown no-arrow mx-1">
            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-bell fa-fw"></i>
                <!-- Counter - Alerts -->
                <span class="badge badge-danger badge-counter">{{ $pendingReservations }}</span>
            </a>
            <!-- Dropdown - Alerts -->
            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="alertsDropdown">
                <h6 class="dropdown-header" style="background-color: #334eac; color: white;">
                    Notifikasi Reservasi
                </h6>
                <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.reservations.index') }}">
                    <div class="mr-3">
                        <div class="icon-circle" style="background-color: #334eac;">
                            <i class="fas fa-clock text-white"></i>
                        </div>
                    </div>
                    <div>
                        <div class="small text-gray-500">{{ now()->format('d M Y') }}</div>
                        <span class="font-weight-bold">{{ $pendingReservations }} reservasi menunggu konfirmasi</span>
                    </div>
                </a>

                <a class="dropdown-item text-center small" style="color: #334eac"
                    href="{{ route('admin.reservations.index') }}">Lihat Semua Reservasi</a>
            </div>
        </li>
        @endif


        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small font-weight-bold">Admin Diskominfo</span>
                <img class="img-profile rounded-circle" src="{{ asset('img/undraw_profile.svg') }}" alt="User Profile">
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a>
            </div>
        </li>
    </ul>
</nav>
<!-- End of Topbar -->

<style>
    .topbar-logo {
        max-height: 50px;   /* batas tinggi maksimal */
        height: auto;
        width: auto;
    }

    /* Responsif di layar kecil */
    @media (max-width: 768px) {
        .topbar-logo {
            max-height: 40px;
        }
    }

    @media (max-width: 576px) {
        .topbar-logo {
            max-height: 30px;
        }
    }
</style>