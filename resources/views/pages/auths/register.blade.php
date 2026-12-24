@extends('layouts.auth.auth')

@section('title', 'Register Page')


@section('content')

    <div
        class="min-h-screen flex items-center justify-center
bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 px-4">

        <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-2">

            <div
                class="hidden md:flex flex-col justify-center p-12
        bg-gradient-to-br from-blue-700 to-indigo-800 text-white">
                <div>
                    <h1 class="text-4xl font-bold mb-4">
                        Create Account
                    </h1>

                    <p class="text-blue-100 leading-relaxed">
                        Buat akun baru untuk mengakses dashboard aplikasi.
                        Kelola data dan aktivitas Anda dengan mudah.
                    </p>
                </div>

                <div class="mt-10 text-sm text-blue-200">
                    © {{ date('Y') }} PT. PRASETYA BANGUN KARYA
                </div>

            </div>


            <div class="p-8 md:p-12">
                <div class="max-w-md mx-auto">

                    <h2 class="text-3xl font-bold text-gray-800 mb-2">
                        Register
                    </h2>

                    <p class="text-gray-500 mb-8">
                        Silahkan lengkapi data untuk membuat akun.
                    </p>

                    @if (session('error'))
                        <div class="mb-5 rounded-lg bg-red-50 border border-red-200 p-4 text-red-600 text-sm">

                            {{ session('error') }}

                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="mb-5">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Lengkap
                            </label>

                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5.121 17.804A9 9 0 0112 15a9 9 0 016.879 2.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </span>

                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap"
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300
                                focus:border-blue-500 focus:ring-2 focus:ring-blue-200
                                outline-none transition"
                                    required>
                            </div>

                            @error('name')
                                <p class="text-sm text-red-500 mt-2">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Email
                            </label>

                            <div class="relative">

                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </span>

                                <input type="email" name="email" value="{{ old('email') }}"
                                    placeholder="example@mail.com"
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300
                                focus:border-blue-500 focus:ring-2 focus:ring-blue-200
                                outline-none transition"
                                    required>

                            </div>

                            @error('email')
                                <p class="text-sm text-red-500 mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <div class="mb-5">

                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Password
                            </label>


                            <div class="relative">

                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">

                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />

                                    </svg>

                                </span>


                                <input type="password" name="password" placeholder="********"
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300
            focus:border-blue-500 focus:ring-2 focus:ring-blue-200
            outline-none transition"
                                    required>

                            </div>


                            @error('password')
                                <p class="text-sm text-red-500 mt-2">
                                    {{ $message }}
                                </p>
                            @enderror


                        </div>

                        <div class="mb-5">

                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Konfirmasi Password
                            </label>


                            <div class="relative">

                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">

                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />

                                    </svg>

                                </span>


                                <input type="password" name="password_confirmation" placeholder="********"
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300
            focus:border-blue-500 focus:ring-2 focus:ring-blue-200
            outline-none transition"
                                    required>

                            </div>


                        </div>

                        <button type="submit"
                            class="w-full py-3 rounded-xl
                        bg-gradient-to-r from-blue-600 to-indigo-600
                        hover:from-blue-700 hover:to-indigo-700
                        text-white font-semibold
                        shadow-lg shadow-blue-500/30
                        transition duration-300">
                            Register
                        </button>

                        <p class="text-center text-sm text-gray-500 mt-6">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                Login
                            </a>
                        </p>

                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection
