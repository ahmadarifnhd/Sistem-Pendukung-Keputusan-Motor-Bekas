<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('homepage')}}">
        <div class="sidebar-brand-icon ">
            <i href="{{route('homepage')}}"><img src="{{ asset('backend') }}/img/logo.png" alt="logo"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Tuku Motor</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <!-- <li class="nav-item active">
        <a class="nav-link" href="{{route('admin.dashboard.index')}}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li> -->
    <!-- Divider -->
    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        DATA MOTOR
    </div>

    <li class="nav-item">
        <a class="nav-link" href="{{route('admin.messages.index')}}">
            <i class="fas fa-fw fa-list"></i>
            <span>Daftar Pesan</span></a>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        SISTEM PENDUKUNG KEPUTUSAN
    </div>

    <!-- Nav Item - Charts -->
    <li class="nav-item">
        <a class="nav-link" href="{{route('motors.index')}}">
            <i class="fas fa-fw fa-motorcycle"></i>
            <span>Alternatif</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{route('kriteria.index')}}">
            <i class="fas fa-fw fa-chart-bar"></i>
            <span>Kriteria</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{route('hitung')}}">
            <i class="fas fa-fw fa-calculator"></i>
            <span>Hitung & Hasil</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        PENGATURAN
    </div>

    <!-- Nav Item - Tables -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('profile') }}">
            <i class="fas fa-fw fa-user"></i>
            <span>Profile</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('logout') }}"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i>
            <span class="logout-text">{{ __('Logout') }}</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->