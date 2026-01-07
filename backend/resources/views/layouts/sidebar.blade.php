<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center"
       href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-text mx-3" style="white-space: nowrap">
            Sistem Arsiparis
        </div>
    </a>

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Nav Item - Cek Permohonan -->
    <li class="nav-item {{ request()->routeIs('admin.cek-permohonan') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.cek-permohonan') }}">
            <i class="fas fa-fw fa-search"></i>
            <span>Cek Permohonan</span>
        </a>
    </li>

    <!-- Nav Item - Terima Berkas -->
    <li class="nav-item {{ request()->routeIs('admin.terima-berkas') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.terima-berkas') }}">
            <i class="fas fa-fw fa-inbox"></i>
            <span>Terima Berkas</span>
        </a>
    </li>

    <!-- Nav Item - Manajemen Lokasi -->
    <li class="nav-item {{ request()->routeIs('admin.manajemen-lokasi') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.manajemen-lokasi') }}">
            <i class="fas fa-fw fa-map-marker-alt"></i>
            <span>Manajemen Lokasi</span>
        </a>
    </li>

    <!-- Nav Item - Penyimpanan Berkas -->
    <li class="nav-item {{ request()->routeIs('admin.penyimpanan-berkas') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.penyimpanan-berkas') }}">
            <i class="fas fa-fw fa-archive"></i>
            <span>Penyimpanan Berkas</span>
        </a>
    </li>

</ul>
