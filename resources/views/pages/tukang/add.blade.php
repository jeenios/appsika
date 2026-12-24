@extends('layouts.app.app')

@section('title', 'Tambah Tukang')

@section('content')

    <div class="container-fluid admin-page">

        <div class="admin-heading">
            <h3>Tambah Tukang</h3>
            <p>Tambahkan data tukang, informasi akun login, dan penempatan proyek.</p>
        </div>

        <div class="admin-card">

            <div class="admin-card-header">
                <h5>
                    <i class="fas fa-user-plus mr-2 text-primary"></i>
                    Form Tambah Tukang
                </h5>
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('tukangs.store') }}">
                    @csrf

                    <div class="row">

                        {{-- Nama Tukang --}}
                        <div class="col-md-6 mb-3">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>

                            <input type="text" name="nama_tukang"
                                class="form-control @error('nama_tukang') is-invalid @enderror"
                                value="{{ old('nama_tukang') }}" placeholder="Masukkan nama lengkap">

                            @error('nama_tukang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6 mb-3">
                            <label>Email <span class="text-danger">*</span></label>

                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="Masukkan email tukang">

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="col-md-6 mb-3">
                            <label>Password <span class="text-danger">*</span></label>

                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter">

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted">
                                Password digunakan untuk login Tukang.
                            </small>
                        </div>

                        {{-- Proyek --}}
                        <div class="col-md-6 mb-3">
                            <label>Proyek <span class="text-danger">*</span></label>

                            <select name="proyek_id" class="form-control @error('proyek_id') is-invalid @enderror">

                                <option value="">-- Pilih Proyek --</option>

                                @foreach ($proyeks as $proyek)
                                    <option value="{{ $proyek->id }}"
                                        {{ old('proyek_id') == $proyek->id ? 'selected' : '' }}>
                                        {{ $proyek->nama_proyek }}
                                    </option>
                                @endforeach

                            </select>

                            @error('proyek_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($proyeks->isEmpty())
                                <small class="text-danger">
                                    Belum ada proyek aktif yang tersedia.
                                </small>
                            @endif
                        </div>

                        {{-- Upah Harian --}}
                        @php
                            // Buang desimal ,00 dari database / dari modelnya bisa di apus kalau gamau pakai ini
                            $upah = (int) old('upah_harian', $tukang->upah_harian ?? 0);
                        @endphp

                        <div class="col-md-6 mb-3">
                            <label>Upah Harian <span class="text-danger">*</span></label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>

                                <input type="text" id="upah_tampil" inputmode="numeric" autocomplete="off"
                                    class="form-control @error('upah_harian') is-invalid @enderror"
                                    value="{{ $upah ? number_format($upah, 0, ',', '.') : '' }}"
                                    placeholder="Contoh: 150.000">
                            </div>

                            <input type="hidden" name="upah_harian" id="upah_harian" value="{{ $upah ?: '' }}">

                            @error('upah_harian')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6 mb-3">
                            <label>Status Tukang <span class="text-danger">*</span></label>

                            <select name="status" class="form-control @error('status') is-invalid @enderror">

                                <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="tidak_aktif" {{ old('status') == 'tidak_aktif' ? 'selected' : '' }}>
                                    Tidak Aktif
                                </option>

                            </select>

                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-end">

                        <a href="{{ route('tukangs.index') }}" class="btn btn-warning btn-sm mr-2">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary btn-sm" {{ $proyeks->isEmpty() ? 'disabled' : '' }}>
                            <i class="fas fa-save mr-1"></i>
                            Simpan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <script>
        document.getElementById('upah_tampil').addEventListener('input', function() {
            const angka = this.value.replace(/\D/g, '');

            document.getElementById('upah_harian').value = angka;
            this.value = angka ? Number(angka).toLocaleString('id-ID') : '';
        });
    </script>

@endsection
