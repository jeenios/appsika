<?php

namespace App\Http\Controllers;

use App\Models\Tukang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        // Sudah login: arahkan sesuai role (diatur di route "/")
        if (Auth::check()) {
            return redirect('/');
        }

        return view('pages.auths.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Semua role login melalui tabel users
        if (!Auth::attempt($credentials)) {
            return $this->gagal('Email atau password yang Anda masukkan salah.');
        }

        $user = Auth::user();

        if (!in_array($user->role, ['admin', 'mandor', 'tukang'])) {
            Auth::logout();

            return $this->gagal('Role akun Anda tidak dikenali.');
        }

        // Tukang harus punya data penempatan yang aktif
        if ($user->role === 'tukang') {
            $aktif = Tukang::where('user_id', $user->id)
                ->where('status', 'aktif')
                ->exists();

            if (!$aktif) {
                Auth::logout();

                return $this->gagal('Akun tukang Anda sedang tidak aktif.');
            }
        }

        $request->session()->regenerate();

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function gagal(string $pesan)
    {
        return back()
            ->withErrors(['email' => $pesan])
            ->onlyInput('email');
    }
}
