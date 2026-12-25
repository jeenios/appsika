@extends('layouts.app.app')

@section('title', 'Data Tukang')

@section('content')

    <div class="container-fluid admin-page">

        <div class="admin-heading">
            <h3>Data Tukang</h3>
            <p>Kelola data tukang dan penempatan proyek pembangunan.</p>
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
                    <i class="fas fa-hard-hat mr-2 text-primary"></i>
                    Daftar Tukang
                </h5>

                <div class="admin-toolbar">
                    <div class="admin-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="tukangSearch" placeholder="Cari nama tukang, proyek...">
                    </div>

                    <a href="{{ route('tukangs.create') }}" class="admin-btn-add">
                        <i class="fas fa-plus"></i>
                        Tambah Tukang
                    </a>
                </div>
            </div>

            <div class="admin-table-responsive">
                <table class="admin-table" id="tukangTable">

                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Nama Tukang</th>
                            <th>Proyek</th>
                            {{-- <th>Kode QR Proyek</th> --}}
                            <th>Upah Harian</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($tukangs as $item)
                            <tr class="tukang-row">

                                <td class="text-center admin-number">
                                    {{ $tukangs->firstItem() + $loop->index }}
                                </td>

                                <td class="admin-name">
                                    {{ $item->user->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->proyek->nama_proyek ?? '-' }}
                                </td>

                                {{-- <td>
                                    @if ($item->proyek)
                                        <div class="d-flex align-items-center" style="gap: 12px;">
                                            <a href="{{ route('proyeks.qr', $item->proyek->id) }}" target="_blank"
                                                title="Lihat QR Code">
                                                <img src="{{ route('proyeks.qr', $item->proyek->id) }}"
                                                    alt="QR {{ $item->proyek->kode_qr }}" width="65" height="65"
                                                    style="border: 1px solid #e5e7eb; border-radius: 6px; padding: 3px;">
                                            </a>
                                            <div>
                                                <small class="d-block font-weight-bold">{{ $item->proyek->kode_qr }}</small>
                                                <a href="{{ route('proyeks.qr.download', $item->proyek->id) }}"
                                                    class="btn btn-sm btn-outline-primary mt-1">
                                                    <i class="fas fa-download mr-1"></i> Download
                                                </a>
                                            </div>
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td> --}}

                                <td>
                                    Rp {{ number_format($item->upah_harian, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($item->status === 'aktif')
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

                                        <a href="{{ route('tukangs.edit', $item->id) }}"
                                            class="admin-btn-action admin-btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('tukangs.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data tukang ini?')">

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
                                <td colspan="7" class="admin-empty">
                                    <i class="fas fa-hard-hat fa-2x mb-2 d-block"></i>
                                    Belum ada data tukang.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noSearchResult" style="display:none;">
                            <td colspan="7" class="admin-empty">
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
                    <strong>{{ $tukangs->firstItem() ?? 0 }}</strong>
                    sampai
                    <strong>{{ $tukangs->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ $tukangs->total() }}</strong> tukang
                </div>

                <div class="admin-pagination">
                    {{ $tukangs->onEachSide(1)->links('pagination::bootstrap-4') }}
                </div>

            </div>

        </div>

    </div>



@endsection
