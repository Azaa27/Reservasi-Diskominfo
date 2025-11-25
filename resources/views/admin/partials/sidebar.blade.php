<!-- Bottom Navbar -->
<nav class="navbar navbar-expand navbar-dark fixed-bottom d-flex justify-content-around"
    style="text-align: center; background-color: #334eac; height: 70px;">
    
    <a class="nav-link text-white {{ request()->is('admin/dashboard') ? 'active' : '' }}"
        href="{{ route('admin.dashboard') }}">
        <i class="fas fa-tachometer-alt" style="font-size: 22px;"></i><br>
        <small>Dashboard</small>
    </a>

    <a class="nav-link text-white {{ request()->is('admin/agendas*') ? 'active' : '' }}"
        href="{{ route('admin.agendas.index') }}">
        <i class="fas fa-calendar-alt" style="font-size: 22px;"></i><br>
        <small>Agendas</small>
    </a>

    <a class="nav-link scan-btn" href="{{ route('admin.scan') }}">
        <div class="scan-icon">
            <i class="fas fa-qrcode"></i>
        </div>
    </a>

    <a class="nav-link text-white {{ request()->is('admin/reservations*') ? 'active' : '' }}"
        href="{{ route('admin.reservations.index') }}">
        <i class="fas fa-ticket-alt" style="font-size: 22px;"></i><br>
        <small>Pengajuan</small>
    </a>

    <a class="nav-link text-white {{ request()->is('admin/buku-tamu*') ? 'active' : '' }}"
        href="{{ route('admin.buku-tamu') }}">
        <i class="fas fa-book" style="font-size: 22px;"></i><br>
        <small>Buku Tamu</small>
    </a>
</nav>

<style>
    body {
        padding-bottom: 80px; /* biar konten tidak ketiban navbar */
    }

    .scan-btn {
        position: relative;
        text-align: center;
    }

    .scan-icon {
        background-color: #fff;
        color: #334eac;
        width: 55px;
        height: 55px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        box-shadow: 0px 4px 8px rgba(0,0,0,0.3);
        margin: 0 auto 5px auto;
    }

    .scan-btn small {
        color: white;
        display: block;
        margin-top: -5px;
    }

    @media (max-width: 576px) {
        .navbar small {
            display: none;
        }
    }
</style>