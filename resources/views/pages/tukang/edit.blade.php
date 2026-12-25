@extends('layouts.app.app')

@section('title', 'Edit Tukang')

@section('content')

    <div class="container-fluid admin-page">

        <div class="admin-heading">
            <h3>Edit Tukang</h3>
            <p>Perbarui akun tukang, penempatan proyek, dan informasi upah.</p>
        </div>

        <div class="admin-card">

            <div class="admin-card-header">
                <h5>
                    <i class="fas fa-user-edit mr-2 text-primary"></i>
                    Form Edit Tukang
                </h5>
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('tukangs.update', $tukang->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        {{-- Akun Tukang --}}
                        <div class="col-md-6 mb-3">
                            <label>Akun Tukang <span class="text-danger">*</span></label>

                            <select name="user_id" class="form-control @error('user_id') is-invalid @enderror">

                                <option value="">-- Pilih Akun Tukang --</option>

                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('user_id', $tukang->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->username }})
                                    </option>
                                @endforeach

                            </select>

                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Proyek --}}
                        <div class="col-md-6 mb-3">
                            <label>Proyek <span class="text-danger">*</span></label>

                            <select name="proyek_id" class="form-control @error('proyek_id') is-invalid @enderror">

                                <option value="">-- Pilih Proyek --</option>

                                @foreach ($proyeks as $proyek)
                                    <option value="{{ $proyek->id }}"
                                        {{ old('proyek_id', $tukang->proyek_id) == $proyek->id ? 'selected' : '' }}>
                                        {{ $proyek->nama_proyek }}
                                    </option>
                                @endforeach

                            </select>

                            @error('proyek_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Upah Harian --}}
                        @php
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

                                <option value="aktif" {{ old('status', $tukang->status) == 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="tidak_aktif"
                                    {{ old('status', $tukang->status) == 'tidak_aktif' ? 'selected' : '' }}>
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

                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-save mr-1"></i>
                            Update
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tampil = document.getElementById('upah_tampil');
            const hidden = document.getElementById('upah_harian');

            tampil.addEventListener('input', function() {
                const angka = this.value.replace(/\D/g, '');

                hidden.value = angka;
                this.value = angka ?
                    Number(angka).toLocaleString('id-ID') :
                    '';
            });
        });
    </script>

@endsection
