<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-user-check"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Absensi</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-home"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('qr.show') }}">
            <i class="fas fa-fw fa-qrcode"></i>
            <span>Tampilkan QR</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.presences') }}">
            <i class="fas fa-fw fa-list"></i>
            <span>Data Presensi</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

</ul>
