@extends('layouts.app.app')

@section('title', 'Data Lembur')

@section('content')

    <div class="container-fluid admin-page">

        <div class="admin-heading">
            <h3>Data Lembur</h3>
            <p>Kelola seluruh informasi lembur tukang pada proyek pembangunan.</p>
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
                    <i class="fas fa-clock mr-2 text-primary"></i>
                    Daftar Lembur
                </h5>

                <div class="admin-toolbar">

                    <div class="admin-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="lemburSearch" placeholder="Cari nama tukang, mandor, proyek...">
                    </div>

                    <a href="{{ route('lemburs.create') }}" class="admin-btn-add">
                        <i class="fas fa-plus"></i>
                        Tambah Lembur
                    </a>

                </div>
            </div>

            <div class="admin-table-responsive">

                <table class="admin-table" id="lemburTable">

                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Nama Tukang</th>
                            <th>Mandor</th>
                            <th>Proyek</th>
                            <th>Tanggal</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Total Jam</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($lemburs as $item)
                            <tr class="lembur-row">

                                <td class="text-center admin-number">
                                    {{ $lemburs->firstItem() + $loop->index }}
                                </td>

                                <td class="admin-name">
                                    {{ $item->tukang->nama_tukang ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->mandor->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->proyek->nama_proyek ?? '-' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                                </td>

                                <td>
                                    <span class="admin-badge admin-badge-admin">
                                        {{ number_format($item->total_jam, 2, ',', '.') }} Jam
                                    </span>
                                </td>

                                <td>
                                    <div class="admin-actions">

                                        <a href="{{ route('lemburs.edit', $item->id) }}"
                                            class="admin-btn-action admin-btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('lemburs.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data lembur ini?')">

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
                                <td colspan="9" class="admin-empty">
                                    <i class="fas fa-clock fa-2x mb-2 d-block"></i>
                                    Belum ada data lembur.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noSearchResult" style="display:none;">
                            <td colspan="9" class="admin-empty">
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
                    <strong>{{ $lemburs->firstItem() ?? 0 }}</strong>
                    sampai
                    <strong>{{ $lemburs->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ $lemburs->total() }}</strong> data lembur
                </div>

                <div class="admin-pagination">
                    {{ $lemburs->onEachSide(1)->links('pagination::bootstrap-4') }}
                </div>

            </div>

        </div>

    </div>

@endsection
