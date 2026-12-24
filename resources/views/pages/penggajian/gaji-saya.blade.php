@extends('layouts.app.app')

@section('title', 'Gaji Saya')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="mb-4">
            <h3 class="font-weight-bold">Gaji Saya</h3>
            <p class="text-muted mb-0">
                Informasi penghasilan dan riwayat penggajian Anda.
            </p>
        </div>

        {{-- Informasi Tukang --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                            style="width:55px;height:55px;font-size:22px;">
                            <i class="fas fa-hard-hat"></i>
                        </div>
                    </div>

                    <div>
                        <h5 class="font-weight-bold mb-1">
                            {{ $tukang->nama_tukang }}
                        </h5>
                        <span class="text-muted small">
                            Data penggajian pribadi
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Riwayat Penggajian --}}
        <div class="card shadow-sm border-0">

            <div class="card-header bg-white py-3">
                <h6 class="font-weight-bold text-primary mb-0">
                    <i class="fas fa-wallet mr-2"></i>
                    Riwayat Penggajian
                </h6>
            </div>

            <div class="card-body">

                @forelse ($penggajians as $item)
                    <div class="border rounded p-3 mb-3">

                        {{-- Periode --}}
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                            <div>
                                <h6 class="font-weight-bold mb-1">
                                    Periode Penggajian
                                </h6>

                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($item->periode->tanggal_mulai)->format('d/m/Y') }}
                                    -
                                    {{ \Carbon\Carbon::parse($item->periode->tanggal_selesai)->format('d/m/Y') }}
                                </small>
                            </div>

                            <span class="badge badge-success px-3 py-2">
                                Penggajian Tercatat
                            </span>
                        </div>

                        <hr>

                        {{-- Rincian Gaji --}}
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Total Kehadiran</small>
                                <h6 class="font-weight-bold">
                                    {{ $item->total_kehadiran }} Hari
                                </h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Upah Harian</small>
                                <h6 class="font-weight-bold">
                                    Rp {{ number_format($item->upah_harian, 0, ',', '.') }}
                                </h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Total Upah Kehadiran</small>
                                <h6 class="font-weight-bold">
                                    Rp {{ number_format($item->total_upah, 0, ',', '.') }}
                                </h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Total Jam Lembur</small>
                                <h6 class="font-weight-bold">
                                    {{ number_format($item->total_lembur, 1, ',', '.') }} Jam
                                </h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Upah Lembur / Jam</small>
                                <h6 class="font-weight-bold">
                                    Rp {{ number_format($item->upah_lembur, 0, ',', '.') }}
                                </h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Total Upah Lembur</small>
                                <h6 class="font-weight-bold">
                                    Rp {{ number_format($item->total_lembur * $item->upah_lembur, 0, ',', '.') }}
                                </h6>
                            </div>

                        </div>

                        {{-- Total Gaji --}}
                        <div class="rounded p-3 mt-2" style="background:#ecfdf5;">

                            <small class="text-success font-weight-bold">
                                TOTAL GAJI
                            </small>

                            <h3 class="font-weight-bold text-success mb-0">
                                Rp {{ number_format($item->total_gaji, 0, ',', '.') }}
                            </h3>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-5">

                        <i class="fas fa-wallet text-muted mb-3" style="font-size:50px;"></i>

                        <h5 class="font-weight-bold">
                            Belum Ada Data Penggajian
                        </h5>

                        <p class="text-muted mb-0">
                            Data gaji Anda akan muncul setelah Admin
                            membuat penggajian.
                        </p>

                    </div>
                @endforelse

                {{-- Pagination --}}
                @if ($penggajians->hasPages())
                    <div class="mt-3">
                        {{ $penggajians->links() }}
                    </div>
                @endif

            </div>
        </div>

    </div>

@endsection
