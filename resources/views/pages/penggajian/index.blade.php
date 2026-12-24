@extends('layouts.app.app')

@section('title', 'Data Penggajian')

@section('content')

    <div class="container-fluid admin-page">

        <div class="admin-heading">
            <h3>Data Penggajian</h3>
            <p>Kelola seluruh informasi penggajian tukang berdasarkan periode kerja.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}

                <button type="button" class="close" data-dismiss="alert">
                    &times;
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}

                <button type="button" class="close" data-dismiss="alert">
                    &times;
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle mr-2"></i>

                <strong>Terjadi kesalahan:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button" class="close" data-dismiss="alert">
                    &times;
                </button>
            </div>
        @endif

        <div class="admin-card">
            <div class="admin-card-header">
                <h5>
                    <i class="fas fa-money-bill-wave mr-2 text-primary"></i>
                    Daftar Penggajian
                </h5>

                <div class="admin-toolbar">
                    <div class="admin-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="penggajianSearch" placeholder="Cari nama tukang atau periode...">
                    </div>

                    <button type="button" class="admin-btn-export" data-toggle="modal" data-target="#modalExportPdf">
                        <i class="fas fa-file-pdf"></i>
                        Export PDF
                    </button>

                    <a href="{{ route('penggajians.create') }}" class="admin-btn-add">
                        <i class="fas fa-plus"></i>
                        Tambah Penggajian
                    </a>

                </div>

            </div>

            <div class="admin-table-responsive">

                <table class="admin-table" id="penggajianTable">

                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Nama Tukang</th>
                            <th>Periode</th>
                            <th>Total Kehadiran</th>
                            <th>Upah Harian</th>
                            <th>Total Upah</th>
                            <th>Total Lembur</th>
                            <th>Upah Lembur</th>
                            <th>Total Gaji</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($penggajians as $item)
                            <tr class="penggajian-row">

                                <td class="text-center admin-number">
                                    {{ $penggajians->firstItem() + $loop->index }}
                                </td>
                                <td class="admin-name">
                                    {{ $item->tukang->nama_tukang ?? '-' }}
                                </td>
                                <td>
                                    @if ($item->periode)
                                        {{ \Carbon\Carbon::parse($item->periode->tanggal_mulai)->format('d/m/Y') }}
                                        -
                                        {{ \Carbon\Carbon::parse($item->periode->tanggal_selesai)->format('d/m/Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <span class="admin-badge admin-badge-admin">
                                        {{ $item->total_kehadiran }} Hari
                                    </span>
                                </td>
                                <td>
                                    Rp {{ number_format($item->upah_harian, 0, ',', '.') }}
                                </td>
                                <td>
                                    Rp {{ number_format($item->total_upah, 0, ',', '.') }}
                                </td>
                                <td>
                                    {{ number_format($item->total_lembur, 2, ',', '.') }} Jam
                                </td>
                                <td>
                                    Rp {{ number_format($item->upah_lembur, 0, ',', '.') }}
                                </td>
                                <td>
                                    <strong class="text-success">
                                        Rp {{ number_format($item->total_gaji, 0, ',', '.') }}
                                    </strong>
                                </td>
                                <td>
                                    <div class="admin-actions">

                                        <a href="{{ route('penggajians.edit', $item->id) }}"
                                            class="admin-btn-action admin-btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('penggajians.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data penggajian ini?')">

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
                                    <i class="fas fa-money-bill-wave fa-2x mb-2 d-block"></i>
                                    Belum ada data penggajian.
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

                    <strong>{{ $penggajians->firstItem() ?? 0 }}</strong>

                    sampai

                    <strong>{{ $penggajians->lastItem() ?? 0 }}</strong>

                    dari

                    <strong>{{ $penggajians->total() }}</strong>

                    data penggajian
                </div>

                <div class="admin-pagination">
                    {{ $penggajians->onEachSide(1)->links('pagination::bootstrap-4') }}
                </div>

            </div>

        </div>

    </div>


    <div class="modal fade export-modal" id="modalExportPdf" tabindex="-1" role="dialog"
        aria-labelledby="modalExportPdfLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered" role="document">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title" id="modalExportPdfLabel">
                        <i class="fas fa-file-pdf text-danger mr-2"></i>
                        Export PDF Penggajian
                    </h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>

                </div>

                <form action="{{ route('penggajians.export-pdf') }}" method="GET">

                    <div class="modal-body">

                        <div class="export-description">
                            <i class="fas fa-info-circle mr-1 text-primary"></i>
                            Pilih nama tukang dan periode penggajian. Sistem akan
                            membuat laporan PDF berdasarkan data yang dipilih.
                        </div>

                        <div class="form-group">

                            <label>
                                Nama Tukang
                                <span class="text-danger">*</span>
                            </label>

                            <select name="tukang_id" class="form-control" required>

                                <option value="">Pilih Nama Tukang</option>

                                @foreach ($tukangs as $tukang)
                                    <option value="{{ $tukang->id }}">
                                        {{ $tukang->nama_tukang }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                        <div class="form-group mb-0">

                            <label>
                                Periode Penggajian
                                <span class="text-danger">*</span>
                            </label>

                            <select name="periode_id" class="form-control" required>

                                <option value="">Pilih Periode Penggajian</option>

                                @foreach ($periodes as $periode)
                                    <option value="{{ $periode->id }}">
                                        {{ $periode->tanggal_mulai->format('d/m/Y') }}
                                        -
                                        {{ $periode->tanggal_selesai->format('d/m/Y') }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i>
                            Batal
                        </button>

                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-file-pdf mr-1"></i>
                            Download PDF
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
