@extends('layouts.app.app')

@section('title', 'Absen Kehadiran')

@section('content')
    <div class="container-fluid px-4">
        <h3 class="mt-3 mb-3">Absen Check In / Check Out</h3>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('kehadirans.store') }}" id="formKehadiran">
                    @csrf
                    <input type="hidden" name="kode_qr" id="kode_qr">
                    <input type="hidden" name="aksi" id="aksi">
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <label class="font-weight-bold">1. Scan / Upload QR Proyek</label>
                    <div class="qr-box mb-3">
                        <div id="qrReader"></div>
                        <div class="qr-actions">
                            <button type="button" id="btnScan" class="btn btn-sm btn-primary">
                                <i class="fa fa-camera"></i> Scan Kamera
                            </button>
                            <label class="btn btn-sm btn-outline-primary mb-0">
                                <i class="fa fa-upload"></i> Upload Foto QR
                                <input type="file" id="qrFile" accept="image/*" hidden>
                            </label>
                        </div>
                        <div id="qrStatus" class="small mt-2 text-muted">QR belum discan.</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Proyek</label>
                            <input type="text" id="namaProyek" class="form-control" placeholder="Otomatis dari QR"
                                readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Nama Tukang</label>

                            <select name="user_id" id="tukang_id" class="form-control" required disabled>
                                <option value="">Scan QR terlebih dahulu</option>
                            </select>

                            <small class="text-muted">
                                Akun tukang akan otomatis dibatasi sesuai proyek penempatan.
                            </small>
                        </div>

                    </div>

                    <label class="font-weight-bold">2. Lokasi Kehadiran</label>
                    <div class="location-card mb-3" id="locationCard">
                        <div class="location-icon"><i class="fa fa-map-marker-alt"></i></div>
                        <div class="location-content">
                            <h6 id="locationTitle">Lokasi Belum Diambil</h6>
                            <p id="statusLokasi">Ambil lokasi perangkat untuk dicek dengan radius proyek.</p>
                        </div>
                        <div class="location-action">
                            <button type="button" id="btnLokasi" class="btn-location">
                                <i class="fa fa-location-arrow"></i> Ambil Lokasi
                            </button>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3" id="boxStatus" hidden>
                            <label>Status Kehadiran</label>
                            <select name="status_kehadiran" id="status_kehadiran" class="form-control" required disabled>
                                <option value="">Pilih Status</option>
                                @foreach (['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpha'] as $status)
                                    <option value="{{ $status }}" @selected(old('status_kehadiran') == $status)>{{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <a href="{{ route('kehadirans.index') }}" class="btn btn-sm btn-warning">
                        <i class="fa fa-arrow-left"></i> KEMBALI
                    </a>
                    <button type="submit" id="btnSimpan" class="btn btn-sm btn-primary" disabled>SIMPAN</button>
                </form>
            </div>
        </div>
    </div>


@endsection
