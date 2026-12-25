@extends('layouts.app.app')

@section('title', 'Data Proyek')

@section('content')

    <div class="container-fluid admin-page">

        <div class="admin-heading">
            <h3>Data Proyek</h3>
            <p>Kelola seluruh informasi proyek pembangunan Anda.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        <div class="admin-card">

            <div class="admin-card-header">
                <h5>
                    <i class="fas fa-building mr-2 text-primary"></i>
                    Daftar Proyek
                </h5>

                <div class="admin-toolbar">
                    <div class="admin-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="proyekSearch" placeholder="Cari nama proyek, mandor, alamat...">
                    </div>

                    <a href="{{ route('proyeks.create') }}" class="admin-btn-add">
                        <i class="fas fa-plus"></i>
                        Tambah Proyek
                    </a>
                </div>
            </div>

            <div class="admin-table-responsive">

                <table class="admin-table" id="proyekTable">

                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Nama Proyek</th>
                            <th>Mandor</th>
                            {{-- <th>Alamat Proyek</th> --}}
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Radius</th>
                            <th>Kode QR Proyek</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($proyeks as $item)
                            <tr class="proyek-row">

                                <td class="text-center admin-number">
                                    {{ $proyeks->firstItem() + $loop->index }}
                                </td>

                                <td class="admin-name">
                                    {{ $item->nama_proyek }}
                                </td>

                                <td>
                                    {{ $item->mandor->name ?? '-' }}
                                </td>

                                {{-- <td>{{ $item->alamat_proyek }}</td> --}}

                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d/m/Y') : '-' }}
                                </td>

                                <td>{{ number_format($item->radius, 0) }} Meter</td>

                                <td>
                                    <div class="d-flex align-items-center" style="gap: 12px;">

                                        {{-- gambar --}}
                                        <a href="{{ route('proyeks.qr', $item->id) }}" target="_blank"
                                            title="Lihat QR Code">

                                            <img src="{{ route('proyeks.qr', $item->id) }}"
                                                alt="QR Code {{ $item->kode_qr }}" width="65" height="65"
                                                style="object-fit: contain; border: 1px solid #e5e7eb; border-radius: 6px; padding: 3px;">

                                        </a>

                                        <div>
                                            <small class="d-block font-weight-bold">
                                                {{ $item->kode_qr }}
                                            </small>

                                            {{-- download --}}
                                            <a href="{{ route('proyeks.qr.download', $item->id) }}"
                                                class="btn btn-sm btn-outline-primary mt-1">

                                                <i class="fas fa-download mr-1"></i>
                                                Download

                                            </a>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    @if ($item->status_proyek === 'aktif')
                                        <span class="admin-badge admin-badge-admin">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="admin-badge admin-badge-mandor">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="admin-actions">

                                        <a href="{{ route('proyeks.edit', $item->id) }}"
                                            class="admin-btn-action admin-btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('proyeks.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="admin-btn-action admin-btn-delete" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="admin-empty">
                                    <i class="fas fa-building fa-2x mb-2 d-block"></i>
                                    Belum ada data proyek.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noSearchResult" style="display:none;">
                            <td colspan="10" class="admin-empty">
                                <i class="fas fa-search fa-2x mb-2 d-block"></i>
                                Data yang dicari tidak ditemukan.
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <div class="admin-card-footer">

                <div class="admin-pagination-info">
                    Menampilkan
                    <strong>{{ $proyeks->firstItem() ?? 0 }}</strong>
                    sampai
                    <strong>{{ $proyeks->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ $proyeks->total() }}</strong> proyek
                </div>

                <div class="admin-pagination">
                    {{ $proyeks->onEachSide(1)->links('pagination::bootstrap-4') }}
                </div>

            </div>

        </div>

    </div>

@endsection
