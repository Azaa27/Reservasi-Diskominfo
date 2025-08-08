<!-- Bottom Navbar -->
<nav class="navbar navbar-expand navbar-dark fixed-bottom d-flex justify-content-around" style="text-align: center; background-color: #7B1FA2;">
<a class="nav-link text-white {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
        <i class="fas fa-tachometer-alt" style="font-size: 20px;"></i><br>
        <small>Dashboard</small>
    </a>

    <a class="nav-link text-white {{ request()->is('admin/agendas*') ? 'active' : '' }}" href="{{ route('admin.agendas.index') }}">
        <i class="fas fa-calendar-alt" style="font-size: 20px;"></i><br>
        <small>Agendas</small>
    </a>

    <a class="nav-link text-white {{ request()->is('admin/pegawai*') ? 'active' : '' }}" href="{{ route('admin.pegawai.index') }}">
        <i class="fas fa-users" style="font-size: 20px;"></i><br>
        <small>Pegawai</small>
    </a>

    <a class="nav-link text-white {{ request()->is('admin/reservations*') ? 'active' : '' }}" href="{{ route('admin.reservations.index') }}">
        <i class="fas fa-ticket-alt" style="font-size: 20px;"></i><br>
        <small>Reservasi</small>
    </a>

    <a class="nav-link text-white {{ request()->is('admin/buku-tamu*') ? 'active' : '' }}" href="{{ route('admin.buku-tamu') }}">
        <i class="fas fa-book" style="font-size: 20px;"></i><br>
        <small>Buku Tamu</small>
    </a>
</nav>