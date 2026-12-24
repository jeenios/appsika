@extends('layouts.app.app')

@section('title', 'Data User')

@section('content')


    <div class="container-fluid admin-page">

        <div class="admin-heading">
            <h3>Data User</h3>
            <p>Kelola seluruh informasi pengguna sistem Anda.</p>
        </div>

        {{-- ALERT --}}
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
                    <i class="fas fa-users mr-2 text-primary"></i>
                    Daftar Pengguna
                </h5>

                <div class="admin-toolbar">

                    <div class="admin-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="userSearch" placeholder="Cari nama, username, email...">
                    </div>

                    <a href="{{ route('users.create') }}" class="admin-btn-add">
                        <i class="fas fa-plus"></i>
                        Tambah User
                    </a>

                </div>
            </div>

            <div class="admin-table-responsive">

                <table class="admin-table" id="userTable">

                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Role</th>
                            <th>Alamat</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($users as $item)
                            <tr class="user-row">

                                <td class="text-center admin-number">
                                    {{ $users->firstItem() + $loop->index }}
                                </td>

                                <td class="admin-name">{{ $item->name }}</td>
                                <td>{{ $item->username }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->no_hp }}</td>

                                <td>
                                    @if ($item->role === 'admin')
                                        <span class="admin-badge admin-badge-admin">Admin</span>
                                    @elseif ($item->role === 'mandor')
                                        <span class="admin-badge admin-badge-mandor">Mandor</span>
                                    @elseif ($item->role === 'tukang')
                                        <span class="admin-badge admin-badge-tukang">Tukang</span>
                                    @endif
                                </td>

                                <td>{{ $item->alamat }}</td>

                                <td>
                                    <div class="admin-actions">

                                        <a href="{{ route('users.edit', $item->id) }}"
                                            class="admin-btn-action admin-btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('users.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus user ini?')">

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
                                <td colspan="8" class="admin-empty">
                                    <i class="fas fa-users fa-2x mb-2 d-block"></i>
                                    Belum ada data user.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noSearchResult" style="display:none;">
                            <td colspan="8" class="admin-empty">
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
                    <strong>{{ $users->firstItem() ?? 0 }}</strong>
                    sampai
                    <strong>{{ $users->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ $users->total() }}</strong> pengguna
                </div>

                <div class="admin-pagination">
                    {{ $users->onEachSide(1)->links('pagination::bootstrap-4') }}
                </div>

            </div>

        </div>

    </div>

@endsection
