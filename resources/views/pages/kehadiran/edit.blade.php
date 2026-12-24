@extends('layouts.app.app')

@section('title', 'Edit Kehadiran')

@section('content')
    <div class="container-fluid px-4">
        <h3 class="mt-3 mb-3">Edit Kehadiran</h3>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('kehadirans.update', $kehadiran->id) }}">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Nama Tukang</label>
                            <select name="tukang_id" class="form-control" required>
                                @foreach ($tukangs as $tukang)
                                    <option value="{{ $tukang->id }}" @selected(old('tukang_id', $kehadiran->tukang_id) == $tukang->id)>
                                        {{ $tukang->nama_tukang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" required
                                value="{{ old('tanggal', \Carbon\Carbon::parse($kehadiran->tanggal)->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Jam Check In</label>
                            <input type="time" name="jam_absen" class="form-control" required
                                value="{{ old('jam_absen', \Carbon\Carbon::parse($kehadiran->jam_absen)->format('H:i')) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Status Kehadiran</label>
                            <select name="status_kehadiran" class="form-control" required>
                                @foreach (['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpha'] as $status)
                                    <option value="{{ $status }}" @selected(old('status_kehadiran', $kehadiran->status_kehadiran) == $status)>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Latitude</label>
                            <input type="text" name="latitude" class="form-control"
                                value="{{ old('latitude', $kehadiran->latitude) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Longitude</label>
                            <input type="text" name="longitude" class="form-control"
                                value="{{ old('longitude', $kehadiran->longitude) }}">
                        </div>
                    </div>

                    <a href="{{ route('kehadirans.index') }}" class="btn btn-sm btn-warning">KEMBALI</a>
                    <button type="submit" class="btn btn-sm btn-primary">UPDATE</button>
                </form>
            </div>
        </div>
    </div>
@endsection
