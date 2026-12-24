@extends('layouts.app.app')

@section('title', 'Data Periode Gaji')

@section('content')

    <div class="container-fluid admin-page">

        <div class="admin-heading">
            <h3>Data Periode Gaji</h3>
            <p>Kelola periode penggajian tukang berdasarkan tanggal dan status periode.</p>
        </div>

        {{-- ALERT SUCCESS --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        {{-- ALERT ERROR --}}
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
                    <i class="fas fa-calendar-alt mr-2 text-primary"></i>
                    Daftar Periode Gaji
                </h5>

                <div class="admin-toolbar">

                    {{-- SEARCH --}}
                    <div class="admin-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="periodeSearch" placeholder="Cari tanggal atau status periode...">
                    </div>

                    {{-- TAMBAH --}}
                    <a href="{{ route('periodegajis.create') }}" class="admin-btn-add">
                        <i class="fas fa-plus"></i>
                        Tambah Periode
                    </a>

                </div>

            </div>

            {{-- TABLE --}}
            <div class="admin-table-responsive">

                <table class="admin-table" id="periodeTable">

                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($periodes as $item)
                            <tr class="periode-row">

                                {{-- NOMOR --}}
                                <td class="text-center admin-number">
                                    {{ $periodes->firstItem() + $loop->index }}
                                </td>

                                {{-- TANGGAL MULAI --}}
                                <td class="admin-name">
                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }}
                                </td>

                                {{-- TANGGAL SELESAI --}}
                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d-m-Y') }}
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if ($item->status === 'Aktif')
                                        <span class="admin-badge admin-badge-admin">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="admin-badge admin-badge-mandor">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                {{-- ACTION --}}
                                <td>
                                    <div class="admin-actions">

                                        {{-- EDIT --}}
                                        <a href="{{ route('periodegajis.edit', $item->id) }}"
                                            class="admin-btn-action admin-btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        {{-- HAPUS --}}
                                        <form action="{{ route('periodegajis.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus periode gaji ini?')">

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
                                <td colspan="5" class="admin-empty">
                                    <i class="fas fa-calendar-alt fa-2x mb-2 d-block"></i>
                                    Belum ada data periode gaji.
                                </td>
                            </tr>
                        @endforelse

                        {{-- HASIL PENCARIAN KOSONG --}}
                        <tr id="noSearchResult" style="display:none;">
                            <td colspan="5" class="admin-empty">
                                <i class="fas fa-search fa-2x mb-2 d-block"></i>
                                Data periode yang dicari tidak ditemukan.
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            {{-- FOOTER --}}
            <div class="admin-card-footer">

                <div class="admin-pagination-info">
                    Menampilkan
                    <strong>{{ $periodes->firstItem() ?? 0 }}</strong>
                    sampai
                    <strong>{{ $periodes->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ $periodes->total() }}</strong>
                    periode gaji
                </div>

                <div class="admin-pagination">
                    {{ $periodes->onEachSide(1)->links('pagination::bootstrap-4') }}
                </div>

            </div>

        </div>

    </div>

@endsection
