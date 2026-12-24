@extends('layouts.app.app')
@section('title', 'Dashboard')
@section('content')

    <div id="content">
        <div class="container-fluid">

            {{-- Header --}}
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <div>
                    <h1 class="h3 mb-1 text-gray-800">Dashboard</h1>
                    <p class="mb-0 text-muted">
                        Selamat datang, {{ auth()->user()->name }}!
                    </p>
                    <small class="text-muted">
                        Hari ini: {{ now()->translatedFormat('l, d F Y') }}
                    </small>
                </div>
            </div>

            {{-- Statistik --}}
            <div class="row">

                {{-- Total Proyek --}}
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Proyek
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($totalProyek) }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-building fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Proyek Aktif --}}
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Proyek Aktif
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($proyekAktif) }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-hard-hat fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Total Tukang --}}
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Total Tukang
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($totalTukang) }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-users fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Total Mandor --}}
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Total Mandor
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($totalMandor) }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kehadiran Hari Ini --}}
                <div class="col-xl-6 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Kehadiran Hari Ini
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($totalKehadiran) }} Orang
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Lembur Hari Ini --}}
                <div class="col-xl-6 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Lembur Hari Ini
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($totalLembur) }} Orang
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

            {{-- Informasi Pengeluaran --}}
            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="m-0 font-weight-bold text-primary">
                            Informasi Pengeluaran
                        </h6>
                        <small class="text-muted">
                            Rekap pengeluaran upah dan lembur berdasarkan periode penggajian.
                        </small>
                    </div>
                </div>

                <div class="card-body">

                    {{-- Filter Bulan dan Tahun --}}
                    <form action="{{ route('dashboard') }}" method="GET" class="row align-items-end mb-4">

                        <div class="col-md-4 mb-2">
                            <label class="font-weight-bold">Pilih Bulan</label>

                            <select name="bulan" class="form-control">
                                @foreach ([
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ] as $nomor => $nama)
                                    <option value="{{ $nomor }}" {{ $bulan == $nomor ? 'selected' : '' }}>
                                        {{ $nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 mb-2">
                            <label class="font-weight-bold">Pilih Tahun</label>

                            <select name="tahun" class="form-control">
                                @foreach ($daftarTahun as $item)
                                    <option value="{{ $item }}" {{ $tahun == $item ? 'selected' : '' }}>
                                        {{ $item }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 mb-2">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-filter mr-1"></i>
                                Terapkan Filter
                            </button>
                        </div>

                    </form>

                    {{-- Kartu Pengeluaran --}}
                    <div class="row">

                        {{-- Pengeluaran Upah --}}
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card border-left-primary shadow-sm h-100 py-3">
                                <div class="card-body">

                                    <div class="row no-gutters align-items-center">

                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-2">
                                                Pengeluaran Upah
                                            </div>

                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                Rp {{ number_format($pengeluaranUpah, 0, ',', '.') }}
                                            </div>
                                        </div>

                                        <div class="col-auto">
                                            <i class="fas fa-wallet fa-2x text-gray-300"></i>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Pengeluaran Lembur --}}
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card border-left-warning shadow-sm h-100 py-3">
                                <div class="card-body">

                                    <div class="row no-gutters align-items-center">

                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-2">
                                                Pengeluaran Lembur
                                            </div>

                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                Rp {{ number_format($pengeluaranLembur, 0, ',', '.') }}
                                            </div>
                                        </div>

                                        <div class="col-auto">
                                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Total Pengeluaran --}}
                        <div class="col-xl-4 col-md-12 mb-3">
                            <div class="card border-left-success shadow-sm h-100 py-3">
                                <div class="card-body">

                                    <div class="row no-gutters align-items-center">

                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-2">
                                                Total Pengeluaran
                                            </div>

                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                                            </div>
                                        </div>

                                        <div class="col-auto">
                                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>

                    <small class="text-muted">
                        Menampilkan pengeluaran bulan
                        <strong>
                            {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}
                            {{ $tahun }}
                        </strong>.
                    </small>

                </div>
            </div>

        </div>
    </div>

@endsection
