@extends('layouts.app.app')

@section('title', 'Edit Periode Gaji')

@section('content')

    <div class="container-fluid px-4">

        <h3 class="mt-3 mb-3">Edit Periode Gaji</h3>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">

                        <form method="POST" action="{{ route('periode-gajis.update', $periode->id) }}">

                            @csrf
                            @method('PUT')

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label>Tanggal Mulai</label>

                                    <input type="date" name="tanggal_mulai"
                                        class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                        value="{{ old('tanggal_mulai', \Carbon\Carbon::parse($periode->tanggal_mulai)->format('Y-m-d')) }}">

                                    @error('tanggal_mulai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Tanggal Selesai</label>

                                    <input type="date" name="tanggal_selesai"
                                        class="form-control @error('tanggal_selesai') is-invalid @enderror"
                                        value="{{ old('tanggal_selesai', \Carbon\Carbon::parse($periode->tanggal_selesai)->format('Y-m-d')) }}">

                                    @error('tanggal_selesai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Status Periode</label>

                                    <select name="status" class="form-control @error('status') is-invalid @enderror">

                                        <option value="">Pilih Status</option>

                                        <option value="Aktif"
                                            {{ old('status', $periode->status) == 'Aktif' ? 'selected' : '' }}>
                                            Aktif
                                        </option>

                                        <option value="Tidak Aktif"
                                            {{ old('status', $periode->status) == 'Tidak Aktif' ? 'selected' : '' }}>
                                            Tidak Aktif
                                        </option>

                                    </select>

                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <a href="{{ route('periode-gajis.index') }}" class="btn btn-secondary">
                                    Kembali
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    Update
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
