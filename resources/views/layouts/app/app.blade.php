<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>@yield('title') | PT. PRASETYA BANGUN KARYA</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/global/global.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @stack('styles')

</head>


<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">

                <img src="{{ asset('img/logo.jpg') }}" alt="Logo PT. Prasetya Bangun Karya" class="company-logo">

                <div class="sidebar-brand-text">
                    PT. PRASETYA<br>BANGUN KARYA
                </div>

            </a>

            <!-- Garis -->
            <hr class="sidebar-divider my-0">

            @php
                $role = Auth::guard('web')->user()?->role;
            @endphp

            {{-- MENU ADMIN --}}
            @if ($role === 'admin')
                <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        <i class="fas fa-fw fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @php
                    $dataMasterActive = request()->routeIs('users.*', 'tukangs.*', 'proyeks.*');
                @endphp

                <div class="sidebar-heading">
                    <a class="sidebar-collapse-link" href="#collapseDataMaster" data-toggle="collapse" role="button"
                        aria-expanded="{{ $dataMasterActive ? 'true' : 'false' }}" aria-controls="collapseDataMaster">
                        <span>Data Master</span>
                        <i class="fas fa-angle-down collapse-arrow"></i>
                    </a>
                </div>

                <div class="collapse {{ $dataMasterActive ? 'show' : '' }}" id="collapseDataMaster">
                    <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('users.index') }}">
                            <i class="fas fa-fw fa-users"></i>
                            <span>Pengguna</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('tukangs.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('tukangs.index') }}">
                            <i class="fas fa-fw fa-hard-hat"></i>
                            <span>Tukang</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('proyeks.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('proyeks.index') }}">
                            <i class="fas fa-fw fa-building"></i>
                            <span>Proyek</span>
                        </a>
                    </li>
                </div>

                <hr class="sidebar-divider">

                @php
                    $laporanActive = request()->routeIs('kehadirans.*');
                @endphp

                <div class="sidebar-heading">
                    <a class="sidebar-collapse-link" href="#collapseLaporan" data-toggle="collapse" role="button"
                        aria-expanded="{{ $laporanActive ? 'true' : 'false' }}" aria-controls="collapseLaporan">
                        <span>Laporan</span>
                        <i class="fas fa-angle-down collapse-arrow"></i>
                    </a>
                </div>

                <div class="collapse {{ $laporanActive ? 'show' : '' }}" id="collapseLaporan">
                    <li class="nav-item {{ request()->routeIs('kehadirans.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('kehadirans.index') }}">
                            <i class="fas fa-fw fa-calendar-check"></i>
                            <span>Kehadiran</span>
                        </a>
                    </li>
                </div>

                <hr class="sidebar-divider">

                @php
                    $keuanganActive = request()->routeIs('periodegajis.*', 'penggajians.*');
                @endphp

                <div class="sidebar-heading">
                    <a class="sidebar-collapse-link" href="#collapseKeuangan" data-toggle="collapse" role="button"
                        aria-expanded="{{ $keuanganActive ? 'true' : 'false' }}" aria-controls="collapseKeuangan">
                        <span>Keuangan</span>
                        <i class="fas fa-angle-down collapse-arrow"></i>
                    </a>
                </div>

                <div class="collapse {{ $keuanganActive ? 'show' : '' }}" id="collapseKeuangan">
                    <li class="nav-item {{ request()->routeIs('periodegajis.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('periodegajis.index') }}">
                            <i class="fas fa-fw fa-calendar-alt"></i>
                            <span>Periode Penggajian</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('penggajians.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('penggajians.index') }}">
                            <i class="fas fa-fw fa-money-bill-wave"></i>
                            <span>Penggajian</span>
                        </a>
                    </li>
                </div>
            @endif

            {{-- MENU MANDOR --}}
            @if ($role === 'mandor')
                <li class="nav-item {{ request()->routeIs('lemburs.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('lemburs.index') }}">
                        <i class="fas fa-fw fa-business-time"></i>
                        <span>Data Lembur</span>
                    </a>
                </li>
            @endif

            {{-- MENU TUKANG --}}
            @if ($role === 'tukang')
                <li class="nav-item {{ request()->routeIs('tukangs.data-saya') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('tukangs.data-saya') }}">
                        <i class="fas fa-fw fa-id-card"></i>
                        <span>Data Saya</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('kehadirans.create') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('kehadirans.create') }}">
                        <i class="fas fa-fw fa-calendar-check"></i>
                        <span>Input Kehadiran</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('kehadirans.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('kehadirans.index') }}">
                        <i class="fas fa-fw fa-clock"></i>
                        <span>Riwayat Kehadiran</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('penggajians.gaji-saya') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('penggajians.gaji-saya') }}">
                        <i class="fas fa-fw fa-money-bill-wave"></i>
                        <span>Gaji Saya</span>
                    </a>
                </li>
            @endif

            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>

        {{-- fix sidebar mobile --}}
        <div id="sidebarOverlay"></div>

        <div id="content-wrapper" class="d-flex flex-column">
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <ul class="navbar-nav ml-auto">

                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span
                                class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->nama_tukang ?? (Auth::user()->name ?? 'Pengguna') }}</span>
                            <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                            aria-labelledby="userDropdown">
                            {{-- <div class="dropdown-divider"></div> --}}
                            <form action="/logout" method="get">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </li>

                </ul>

            </nav>

            <div class="container-fluid">
                @yield('content')
            </div>

            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; PT. PRASETYA BANGUN KARYA</span>
                    </div>
                </div>
            </footer>

        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    @include('partials.scripts.search')
    @include('partials.scripts.template')
    @include('partials.scripts.kehadiran')
    @include('partials.scripts.proyek')
    @include('partials.scripts.penggajian')
    @include('partials.scripts.lembur')


</body>

</html>
