@extends('layouts.app.app')

@section('title', 'Data Saya')

@section('content')
    <div class="container-fluid admin-page">

        <div class="admin-heading">
            <h3>Data Saya</h3>
            <p>Informasi penempatan, upah, dan QR Code proyek Anda.</p>
        </div>

        @if (!$tukang)
            <div class="alert alert-warning">
                Data tukang Anda belum didaftarkan. Silakan hubungi admin.
            </div>
        @else
            <div class="row">
                <div class="col-lg-8 mb-3">
                    <div class="admin-card h-100">
                        <div class="admin-card-header">
                            <h5><i class="fas fa-id-card mr-2 text-primary"></i> Profil Tukang</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <th width="35%">Nama</th>
                                        <td>{{ $tukang->user->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $tukang->user->email ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Proyek</th>
                                        <td>{{ $tukang->proyek->nama_proyek ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Upah Harian</th>
                                        <td>Rp {{ number_format($tukang->upah_harian, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            <span
                                                class="badge badge-{{ $tukang->status === 'aktif' ? 'success' : 'secondary' }}">
                                                {{ $tukang->status === 'aktif' ? 'Aktif' : 'Tidak Aktif' }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-3">
                    <div class="admin-card h-100">
                        <div class="admin-card-header">
                            <h5><i class="fas fa-qrcode mr-2 text-primary"></i> QR Code Proyek</h5>
                        </div>
                        <div class="card-body text-center">
                            @if ($tukang->status === 'aktif' && $tukang->proyek)
                                <img src="{{ route('tukangs.data-saya.qr') }}" alt="QR Code Proyek"
                                    class="img-fluid border rounded p-2 mb-3" style="max-width:240px;">
                                <div>
                                    <a href="{{ route('tukangs.data-saya.qr.download') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-download mr-1"></i> Download QR Proyek
                                    </a>
                                </div>
                            @else
                                <p class="text-muted mb-0">QR Code proyek belum tersedia.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
