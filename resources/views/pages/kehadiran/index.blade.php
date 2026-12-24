@extends('layouts.app.app')

@section('title', 'Data Kehadiran')

@section('content')
    <div class="container-fluid admin-page">

        <div class="admin-heading">
            <h3>Data Kehadiran</h3>
            <p>Kelola seluruh informasi kehadiran tukang pada proyek pembangunan.</p>
        </div>

        @foreach (['success' => 'check-circle', 'error' => 'exclamation-circle'] as $tipe => $ikon)
            @if (session($tipe))
                <div class="alert alert-{{ $tipe === 'error' ? 'danger' : 'success' }} alert-dismissible fade show">
                    <i class="fas fa-{{ $ikon }} mr-2"></i>
                    {{ session($tipe) }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif
        @endforeach

        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-calendar-check mr-2 text-primary"></i> Daftar Kehadiran</h5>

                <div class="admin-toolbar">
                    <div class="admin-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="kehadiranSearch" placeholder="Cari tukang, proyek, status...">
                    </div>
                    <a href="{{ route('kehadirans.create') }}" class="admin-btn-add" style="background:#16a34a;">
                        <i class="fas fa-sign-in-alt"></i> Check In
                    </a>
                    <a href="{{ route('kehadirans.checkout') }}" class="admin-btn-add" style="background:#ea580c;">
                        <i class="fas fa-sign-out-alt"></i> Check Out
                    </a>
                </div>
            </div>

            <div class="admin-table-responsive">
                <table class="admin-table" id="kehadiranTable">
                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Nama Tukang</th>
                            <th>Proyek</th>
                            <th>Tanggal</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Lokasi Masuk</th>
                            <th>Lokasi Keluar</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kehadirans as $item)
                            @php
                                $bekerja = in_array($item->status_kehadiran, ['Hadir', 'Terlambat']);
                                $bisaKeluar =
                                    $bekerja && !$item->jam_keluar && \Carbon\Carbon::parse($item->tanggal)->isToday();
                                $badgeClass = match (strtolower($item->status_kehadiran)) {
                                    'hadir' => 'admin-badge-success',
                                    'terlambat' => 'admin-badge-warning',
                                    'izin', 'sakit' => 'admin-badge-info',
                                    'alpha' => 'admin-badge-danger',
                                    default => 'admin-badge-admin',
                                };
                            @endphp
                            <tr class="kehadiran-row">
                                <td class="text-center admin-number">{{ $kehadirans->firstItem() + $loop->index }}</td>
                                <td class="admin-name">{{ $item->tukang->nama_tukang ?? '-' }}</td>
                                <td>{{ $item->proyek->nama_proyek ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                <td>
                                    <span class="admin-badge admin-badge-success">
                                        {{ \Carbon\Carbon::parse($item->jam_absen)->format('H:i') }}
                                    </span>
                                </td>
                                <td>
                                    @if ($item->jam_keluar)
                                        <span class="admin-badge admin-badge-warning">
                                            {{ \Carbon\Carbon::parse($item->jam_keluar)->format('H:i') }}
                                        </span>
                                    @elseif ($bekerja)
                                        <span class="admin-badge admin-badge-secondary">Belum check out</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if ($item->latitude)
                                        <a href="https://www.google.com/maps?q={{ $item->latitude }},{{ $item->longitude }}"
                                            target="_blank"><i class="fas fa-map-marker-alt mr-1"></i>Lihat</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if ($item->latitude_keluar)
                                        <a href="https://www.google.com/maps?q={{ $item->latitude_keluar }},{{ $item->longitude_keluar }}"
                                            target="_blank"><i class="fas fa-map-marker-alt mr-1"></i>Lihat</a>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if ($item->jam_keluar)
                                        <span class="admin-badge admin-badge-success">
                                            <i class="fas fa-check-circle mr-1"></i> Selesai
                                        </span>
                                    @else
                                        <span class="admin-badge admin-badge-warning">
                                            <i class="fas fa-clock mr-1"></i> Belum Selesai
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if ($item->jam_keluar)
                                        <span class="admin-badge admin-badge-success">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="admin-badge admin-badge-warning">
                                            Belum Selesai
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="admin-empty">Belum ada data kehadiran.</td>
                            </tr>
                        @endforelse

                        <tr id="noSearchResult" style="display:none;">
                            <td colspan="10" class="admin-empty">Data yang dicari tidak ditemukan.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="admin-card-footer">
                <div class="admin-pagination-info">
                    Menampilkan <strong>{{ $kehadirans->firstItem() ?? 0 }}</strong>
                    sampai <strong>{{ $kehadirans->lastItem() ?? 0 }}</strong>
                    dari <strong>{{ $kehadirans->total() }}</strong> data kehadiran
                </div>
                <div class="admin-pagination">
                    {{ $kehadirans->onEachSide(1)->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
@endsection
