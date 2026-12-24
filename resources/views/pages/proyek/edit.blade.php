@extends('layouts.app.app')

@section('title', 'Edit Proyek')

@section('content')

    <div class="container-fluid project-page">

        <div class="project-heading">
            <h3>Edit Proyek</h3>
            <p class="text-muted mb-0">
                Perbarui data proyek dan sesuaikan lokasi proyek untuk kebutuhan absensi.
            </p>
        </div>

        <div class="card project-card">
            <div class="card-body">

                <form method="POST" action="{{ route('proyeks.update', $proyek->id) }}" id="formProyek">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        {{-- NAMA PROYEK --}}
                        <div class="col-md-6 mb-3">
                            <label>Nama Proyek</label>

                            <input type="text" name="nama_proyek"
                                class="form-control @error('nama_proyek') is-invalid @enderror"
                                value="{{ old('nama_proyek', $proyek->nama_proyek) }}" placeholder="Masukkan nama proyek"
                                required>

                            @error('nama_proyek')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- MANDOR --}}
                        <div class="col-md-6 mb-3">
                            <label>Mandor</label>

                            <select name="mandor_id" class="form-control @error('mandor_id') is-invalid @enderror">

                                <option value="">Pilih Mandor</option>

                                @foreach ($mandors as $mandor)
                                    <option value="{{ $mandor->id }}"
                                        {{ old('mandor_id', $proyek->mandor_id) == $mandor->id ? 'selected' : '' }}>
                                        {{ $mandor->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('mandor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- ALAMAT --}}
                        <div class="col-md-12 mb-3">
                            <label>Alamat Proyek</label>

                            <textarea name="alamat_proyek" rows="3" class="form-control @error('alamat_proyek') is-invalid @enderror"
                                placeholder="Masukkan alamat proyek">{{ old('alamat_proyek', $proyek->alamat_proyek) }}</textarea>

                            @error('alamat_proyek')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- TANGGAL MULAI --}}
                        <div class="col-md-6 mb-3">
                            <label>Tanggal Mulai</label>

                            <input type="date" name="tanggal_mulai"
                                class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                value="{{ old('tanggal_mulai', $proyek->tanggal_mulai ? \Carbon\Carbon::parse($proyek->tanggal_mulai)->format('Y-m-d') : '') }}"
                                required>

                            @error('tanggal_mulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- TANGGAL SELESAI --}}
                        <div class="col-md-6 mb-3">
                            <label>Tanggal Selesai</label>

                            <input type="date" name="tanggal_selesai"
                                class="form-control @error('tanggal_selesai') is-invalid @enderror"
                                value="{{ old('tanggal_selesai', $proyek->tanggal_selesai ? \Carbon\Carbon::parse($proyek->tanggal_selesai)->format('Y-m-d') : '') }}">

                            @error('tanggal_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- LOKASI PROYEK --}}
                        <div class="col-md-12 mb-4">

                            <label class="font-weight-bold mb-3">
                                <i class="fas fa-map-marker-alt text-primary"></i>
                                Lokasi Proyek
                            </label>

                            <input type="hidden" name="latitude" id="latitude"
                                value="{{ old('latitude', $proyek->latitude) }}">

                            <input type="hidden" name="longitude" id="longitude"
                                value="{{ old('longitude', $proyek->longitude) }}">

                            {{-- STATUS LOKASI --}}
                            <div class="location-card" id="locationCard">

                                <div class="location-icon" id="locationIcon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>

                                <div class="location-content">

                                    <h6 id="locationTitle">
                                        Lokasi Proyek
                                    </h6>

                                    <p id="statusLokasi">
                                        Lokasi proyek yang tersimpan.
                                    </p>

                                    <div class="location-coordinate" id="locationCoordinate" style="display:none;">

                                        <span>
                                            Latitude:
                                            <strong id="latitudeText"></strong>
                                        </span>

                                        <span>
                                            Longitude:
                                            <strong id="longitudeText"></strong>
                                        </span>

                                    </div>

                                </div>

                                <div class="location-action">

                                    <button type="button" id="btnLokasi" class="btn-location">

                                        <i class="fas fa-location-arrow"></i>
                                        AMBIL LOKASI GPS

                                    </button>

                                </div>

                            </div>

                            {{-- PENCARIAN LOKASI --}}
                            <div class="mt-4">

                                <label class="font-weight-bold">
                                    <i class="fas fa-search text-primary"></i>
                                    Cari Lokasi Secara Manual
                                </label>

                                <div class="input-group search-group">

                                    <input type="text" id="searchLokasi" class="form-control"
                                        placeholder="Contoh: Proyek di Sumber, Kabupaten Cirebon">

                                    <div class="input-group-append">

                                        <button type="button" id="btnCariLokasi" class="btn btn-primary">

                                            <i class="fas fa-search"></i>
                                            CARI LOKASI

                                        </button>

                                    </div>

                                </div>

                                <small class="text-muted">
                                    Cari berdasarkan nama jalan, desa, kecamatan, kota,
                                    atau nama tempat.
                                </small>

                                <div id="hasilPencarian" class="mt-3"></div>

                            </div>

                            {{-- PETA --}}
                            <div class="mt-4">

                                <div class="d-flex justify-content-between align-items-center mb-2">

                                    <label class="font-weight-bold mb-0">
                                        <i class="fas fa-map-marked-alt text-primary"></i>
                                        Peta Lokasi Proyek
                                    </label>

                                    <button type="button" id="btnResetPeta" class="btn btn-sm btn-outline-secondary">

                                        <i class="fas fa-undo"></i>
                                        Reset Lokasi

                                    </button>

                                </div>

                                <div class="alert alert-info py-2">
                                    <i class="fas fa-info-circle"></i>
                                    Lokasi proyek saat ini ditampilkan pada peta.
                                    Anda dapat mencari lokasi baru, klik titik pada peta,
                                    atau geser marker untuk mengubah lokasi.
                                </div>

                                <div id="mapProyek"></div>

                                <div class="map-information mt-2">
                                    <i class="fas fa-map-pin"></i>
                                    Pastikan marker berada tepat pada lokasi proyek.
                                </div>

                            </div>

                            @error('latitude')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror

                            @error('longitude')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror

                        </div>

                        {{-- RADIUS --}}
                        <div class="col-md-6 mb-3">

                            <label>Radius (Meter)</label>

                            <input type="number" step="0.01" min="1" name="radius"
                                class="form-control @error('radius') is-invalid @enderror"
                                value="{{ old('radius', $proyek->radius ?? 100) }}" required>

                            @error('radius')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        {{-- STATUS --}}
                        <div class="col-md-6 mb-3">

                            <label>Status Proyek</label>

                            <select name="status_proyek"
                                class="form-control @error('status_proyek') is-invalid @enderror">

                                <option value="aktif"
                                    {{ old('status_proyek', $proyek->status_proyek) == 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="tidak_aktif"
                                    {{ old('status_proyek', $proyek->status_proyek) == 'tidak_aktif' ? 'selected' : '' }}>
                                    Tidak Aktif
                                </option>

                            </select>

                            @error('status_proyek')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                    {{-- BUTTON --}}
                    <div class="mt-3">

                        <a href="{{ route('proyeks.index') }}" class="btn btn-sm btn-warning">

                            <i class="fas fa-arrow-left"></i>
                            KEMBALI

                        </a>

                        <button type="submit" class="btn btn-sm btn-primary">

                            <i class="fas fa-save"></i>
                            UPDATE PROYEK

                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

@endsection
