@extends('layouts.app.app')

@section('title', 'Akses Ditolak')

@section('content')

    {{-- jika tidak mau ada sidebarnya hapus aja layout yang diatas cssnya ada di global di bawah --}}
    <div class="container-fluid">
        <div class="error-page">

            <div class="error-content">

                <i class="fas fa-lock error-icon"></i>

                <h2 class="error-code">
                    403 - Akses Ditolak
                </h2>

                <p class="error-message">
                    Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.
                </p>

                @if (auth()->check() && auth()->user()->role === 'mandor')
                    <a href="{{ route('lemburs.index') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali ke Data Lembur
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali ke Dashboard
                    </a>
                @endif

            </div>

        </div>
    </div>

@endsection
