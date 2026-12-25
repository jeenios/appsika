@extends('layouts.app.app')

@section('title', 'Edit Lembur')

@section('content')

    <div class="container-fluid px-4">

        <div class="mt-3 mb-3">
            <h3 class="mb-1">Edit Lembur</h3>
            <p class="text-muted mb-0">Perbarui data lembur tukang.</p>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">

                <form method="POST" action="{{ route('lemburs.update', $lembur->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Tukang</label>

                            <select name="user_id" id="user_id"
                                class="form-control @error('user_id') is-invalid @enderror" required>

                                <option value="">Pilih Tukang</option>

                                @foreach ($tukangs as $tukang)
                                    <option value="{{ $tukang->user_id }}"
                                        data-proyek="{{ $tukang->proyek->nama_proyek ?? '-' }}"
                                        @selected(old('user_id', $lembur->tukang->user_id ?? '') == $tukang->user_id)>
                                        {{ $tukang->user->name ?? '-' }}
                                    </option>
                                @endforeach

                            </select>

                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Proyek</label>

                            <input type="text" id="nama_proyek" class="form-control"
                                value="{{ $lembur->proyek->nama_proyek ?? '-' }}" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Lembur</label>

                            <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                                value="{{ old('tanggal', \Carbon\Carbon::parse($lembur->tanggal)->format('Y-m-d')) }}"
                                required>

                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tarif Lembur per Jam</label>

                            <input type="text" class="form-control" value="Rp25.000 / Jam" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jam Mulai</label>

                            <input type="time" name="jam_mulai" id="jam_mulai"
                                class="form-control @error('jam_mulai') is-invalid @enderror"
                                value="{{ old('jam_mulai', \Carbon\Carbon::parse($lembur->jam_mulai)->format('H:i')) }}"
                                required>

                            @error('jam_mulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jam Selesai</label>

                            <input type="time" name="jam_selesai" id="jam_selesai"
                                class="form-control @error('jam_selesai') is-invalid @enderror"
                                value="{{ old('jam_selesai', \Carbon\Carbon::parse($lembur->jam_selesai)->format('H:i')) }}"
                                required>

                            @error('jam_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Total Jam Lembur</label>

                            <input type="text" id="total_jam" class="form-control"
                                value="{{ number_format($lembur->total_jam, 2, ',', '.') }} Jam" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Total Upah Lembur</label>

                            <input type="text" id="estimasi_upah" class="form-control fw-bold"
                                value="Rp{{ number_format($lembur->total_jam * 25000, 0, ',', '.') }}" readonly>
                        </div>

                    </div>

                    <hr>

                    <a href="{{ route('lemburs.index') }}" class="btn btn-sm btn-warning">
                        <i class="fa fa-arrow-left"></i> KEMBALI
                    </a>

                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fa fa-save"></i> UPDATE
                    </button>

                </form>

            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const selectTukang = document.getElementById('user_id');
            const namaProyek = document.getElementById('nama_proyek');

            const jamMulai = document.getElementById('jam_mulai');
            const jamSelesai = document.getElementById('jam_selesai');

            const totalJamInput = document.getElementById('total_jam');
            const estimasiUpah = document.getElementById('estimasi_upah');

            const tarifPerJam = 25000;

            function formatRupiah(angka) {
                return 'Rp' + Math.round(angka).toLocaleString('id-ID');
            }

            function tampilkanProyek() {
                const option = selectTukang.options[selectTukang.selectedIndex];

                namaProyek.value = option && option.value ?
                    option.dataset.proyek || '-' :
                    '-';
            }

            function hitungLembur() {

                if (!jamMulai.value || !jamSelesai.value) {
                    totalJamInput.value = '0 Jam';
                    estimasiUpah.value = 'Rp0';
                    return;
                }

                const [mulaiJam, mulaiMenit] = jamMulai.value.split(':').map(Number);
                const [selesaiJam, selesaiMenit] = jamSelesai.value.split(':').map(Number);

                let mulai = (mulaiJam * 60) + mulaiMenit;
                let selesai = (selesaiJam * 60) + selesaiMenit;

                if (selesai <= mulai) {
                    selesai += 1440;
                }

                const menit = selesai - mulai;
                const jam = menit / 60;
                const upah = jam * tarifPerJam;

                totalJamInput.value = jam.toFixed(2) + ' Jam';
                estimasiUpah.value = formatRupiah(upah);
            }

            selectTukang.addEventListener('change', tampilkanProyek);
            jamMulai.addEventListener('change', hitungLembur);
            jamSelesai.addEventListener('change', hitungLembur);

            tampilkanProyek();
            hitungLembur();

        });
    </script>

@endsection
