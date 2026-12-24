@extends('layouts.app.app')

@section('title', 'Tambah Lembur')

@section('content')

    <div class="container-fluid px-4">

        <h3 class="mt-3 mb-3">Tambah Lembur</h3>

        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-body">

                        <form method="POST" action="{{ route('lemburs.store') }}">
                            @csrf

                            <div class="row">

                                @if (auth()->user()->role === 'admin')

                                    <div class="col-md-6 mb-3">
                                        <label>Mandor</label>

                                        <select name="mandor_id"
                                            class="form-control @error('mandor_id') is-invalid @enderror">

                                            <option value="">Pilih Mandor</option>

                                            @foreach ($mandors as $mandor)
                                                <option value="{{ $mandor->id }}"
                                                    {{ old('mandor_id') == $mandor->id ? 'selected' : '' }}>
                                                    {{ $mandor->name }}
                                                </option>
                                            @endforeach

                                        </select>

                                        @error('mandor_id')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                @endif

                                <div class="col-md-6 mb-3">
                                    <label>Nama Tukang</label>

                                    <select name="tukang_id" class="form-control @error('tukang_id') is-invalid @enderror">

                                        <option value="">Pilih Tukang</option>

                                        @foreach ($tukangs as $tukang)
                                            <option value="{{ $tukang->id }}"
                                                {{ old('tukang_id') == $tukang->id ? 'selected' : '' }}>
                                                {{ $tukang->nama_tukang }}
                                            </option>
                                        @endforeach

                                    </select>

                                    @error('tukang_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Proyek</label>

                                    <select name="proyek_id" id="proyek_id"
                                        class="form-control @error('proyek_id') is-invalid @enderror">

                                        <option value="">Pilih Proyek</option>

                                        @foreach ($proyeks as $proyek)
                                            <option value="{{ $proyek->id }}">
                                                {{ $proyek->nama_proyek }}
                                            </option>
                                        @endforeach

                                    </select>

                                    @error('proyek_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Tanggal Lembur</label>

                                    <input type="date" name="tanggal"
                                        class="form-control @error('tanggal') is-invalid @enderror"
                                        value="{{ old('tanggal') }}">

                                    @error('tanggal')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Jam Mulai</label>

                                    <input type="time" name="jam_mulai"
                                        class="form-control @error('jam_mulai') is-invalid @enderror"
                                        value="{{ old('jam_mulai') }}">

                                    @error('jam_mulai')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Jam Selesai</label>

                                    <input type="time" name="jam_selesai"
                                        class="form-control @error('jam_selesai') is-invalid @enderror"
                                        value="{{ old('jam_selesai') }}">

                                    @error('jam_selesai')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="mb-3">

                                <a href="{{ route('lemburs.index') }}" class="btn btn-sm btn-warning">
                                    <i class="fa fa-arrow-left"></i> KEMBALI
                                </a>

                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="fa fa-save"></i> SIMPAN
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection
