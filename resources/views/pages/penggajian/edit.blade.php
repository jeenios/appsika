@extends('layouts.app.app')

@section('title', 'Edit Penggajian')

@section('content')

    <div class="container-fluid px-4 payroll-page">

        <div class="payroll-header">
            <div>
                <h3>Edit Penggajian</h3>
                <p>Perbarui data dan perhitungan gaji tukang berdasarkan periode kerja.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('penggajians.update', $penggajian->id) }}" id="formPenggajian">
            @csrf
            @method('PUT')

            {{-- INFORMASI PENGGAJIAN --}}
            <div class="payroll-card">
                <div class="payroll-card-header">
                    <div class="section-icon">
                        <i class="fa fa-user"></i>
                    </div>
                    <div>
                        <h5>Informasi Penggajian</h5>
                        <small>Tentukan tukang dan periode penggajian.</small>
                    </div>
                </div>

                <div class="payroll-card-body">
                    <div class="row payroll-form">

                        <div class="col-md-6 form-group">
                            <label>Nama Tukang <span class="text-danger">*</span></label>

                            <select name="user_id" id="user_id"
                                class="form-control @error('user_id') is-invalid @enderror" required>

                                <option value="">Pilih Nama Tukang</option>

                                @foreach ($tukangs as $tukang)
                                    <option value="{{ $tukang->user_id }}"
                                        {{ old('user_id', $penggajian->user_id) == $tukang->user_id ? 'selected' : '' }}>
                                        {{ $tukang->user->name ?? '-' }}
                                    </option>
                                @endforeach

                            </select>

                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Periode Gaji <span class="text-danger">*</span></label>

                            <select name="periode_id" id="periode_id"
                                class="form-control @error('periode_id') is-invalid @enderror" required>

                                <option value="">Pilih Periode Gaji</option>

                                @foreach ($periodes as $periode)
                                    <option value="{{ $periode->id }}"
                                        {{ old('periode_id', $penggajian->periode_id) == $periode->id ? 'selected' : '' }}>
                                        {{ $periode->tanggal_mulai->format('d/m/Y') }}
                                        - {{ $periode->tanggal_selesai->format('d/m/Y') }}
                                    </option>
                                @endforeach

                            </select>

                            @error('periode_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="payroll-loading" id="loadingData">
                        <i class="fa fa-spinner fa-spin"></i>
                        Sedang mengambil data kehadiran dan lembur...
                    </div>
                </div>
            </div>

            {{-- RINGKASAN AKTIVITAS --}}
            <div class="payroll-card">
                <div class="payroll-card-header">
                    <div class="section-icon">
                        <i class="fa fa-calendar-check"></i>
                    </div>
                    <div>
                        <h5>Ringkasan Aktivitas Kerja</h5>
                        <small>Data kehadiran dan lembur sesuai periode yang dipilih.</small>
                    </div>
                </div>

                <div class="payroll-card-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <div class="payroll-stat stat-blue">
                                <div class="stat-icon">
                                    <i class="fa fa-calendar-check"></i>
                                </div>

                                <div class="stat-label">Total Kehadiran</div>

                                <h4 class="stat-value">
                                    <span id="display_kehadiran">
                                        {{ $penggajian->total_kehadiran ?? 0 }}
                                    </span>
                                    <span class="stat-unit">Hari</span>
                                </h4>

                                <input type="hidden" name="total_kehadiran" id="total_kehadiran"
                                    value="{{ old('total_kehadiran', $penggajian->total_kehadiran ?? 0) }}">
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="payroll-stat stat-orange">
                                <div class="stat-icon">
                                    <i class="fa fa-clock"></i>
                                </div>

                                <div class="stat-label">Total Jam Lembur</div>

                                <h4 class="stat-value">
                                    <span id="display_lembur">
                                        {{ $penggajian->total_lembur ?? 0 }}
                                    </span>
                                    <span class="stat-unit">Jam</span>
                                </h4>

                                <input type="hidden" name="total_lembur" id="total_lembur"
                                    value="{{ old('total_lembur', $penggajian->total_lembur ?? 0) }}">
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- RINCIAN GAJI --}}
            <div class="payroll-card">
                <div class="payroll-card-header">
                    <div class="section-icon">
                        <i class="fa fa-money-bill-wave"></i>
                    </div>
                    <div>
                        <h5>Rincian Perhitungan Gaji</h5>
                        <small>Perhitungan upah harian dan lembur.</small>
                    </div>
                </div>

                <div class="payroll-card-body">
                    <div class="row payroll-form">

                        <div class="col-md-6 form-group">
                            <label>Upah Harian</label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>

                                <input type="text" id="upah_harian_display" class="form-control"
                                    value="{{ number_format($penggajian->upah_harian ?? 0, 0, ',', '.') }}" readonly>
                            </div>

                            <input type="hidden" name="upah_harian" id="upah_harian"
                                value="{{ old('upah_harian', $penggajian->upah_harian ?? 0) }}">
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Total Upah Kehadiran</label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>

                                <input type="text" id="total_upah_display" class="form-control"
                                    value="{{ number_format($penggajian->total_upah ?? 0, 0, ',', '.') }}" readonly>
                            </div>

                            <input type="hidden" name="total_upah" id="total_upah"
                                value="{{ old('total_upah', $penggajian->total_upah ?? 0) }}">
                        </div>

                        {{-- UPAH LEMBUR OPSIONAL --}}
                        <div class="col-md-6 form-group">
                            <label>Upah Lembur Per Jam</label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>

                                <input type="text" id="upah_lembur_display" class="form-control"
                                    value="{{ number_format((float) old('upah_lembur', $penggajian->upah_lembur ?? 0), 0, ',', '.') }}"
                                    placeholder="Kosongkan jika tidak ada lembur" autocomplete="off">
                            </div>

                            <input type="hidden" name="upah_lembur" id="upah_lembur"
                                value="{{ old('upah_lembur', $penggajian->upah_lembur ?? 0) }}">

                            @error('upah_lembur')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror

                            <div class="payroll-hint">
                                Opsional. Isi nominal jika tukang memiliki jam lembur.
                                Jika tidak ada lembur, biarkan kosong.
                            </div>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Total Upah Lembur</label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>

                                <input type="text" id="total_lembur_rupiah" class="form-control"
                                    value="{{ number_format(($penggajian->total_lembur ?? 0) * ($penggajian->upah_lembur ?? 0), 0, ',', '.') }}"
                                    readonly>
                            </div>
                        </div>

                    </div>

                    {{-- TOTAL GAJI --}}
                    <div class="payroll-total">
                        <div class="total-label">
                            <i class="fa fa-wallet mr-1"></i>
                            TOTAL GAJI YANG DITERIMA
                        </div>

                        <h2 class="total-value" id="display_total_gaji">
                            Rp {{ number_format($penggajian->total_gaji ?? 0, 0, ',', '.') }}
                        </h2>

                        <div class="total-description">
                            Total upah kehadiran + total upah lembur
                        </div>

                        <input type="hidden" name="total_gaji" id="total_gaji"
                            value="{{ old('total_gaji', $penggajian->total_gaji ?? 0) }}">
                    </div>

                    {{-- TOMBOL --}}
                    <div class="payroll-actions">

                        <a href="{{ route('penggajians.index') }}" class="btn btn-payroll-back">
                            <i class="fa fa-arrow-left mr-1"></i>
                            KEMBALI
                        </a>

                        <button type="submit" class="btn btn-payroll-save" id="btnSimpan">
                            <i class="fa fa-save mr-1"></i>
                            UPDATE PENGGAJIAN
                        </button>

                    </div>
                </div>
            </div>

        </form>
    </div>

@endsection
