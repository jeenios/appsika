<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();

            if ($user->role === 'admin') {
                return redirect()->route('dashboard');
            }

            if ($user->role === 'mandor') {
                return redirect('/lemburs');
            }

            Auth::guard('web')->logout();
        }

        if (Auth::guard('tukang')->check()) {
            return redirect()->route('kehadirans.index');
        }

        return view('pages.auths.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Login Admin dan Mandor melalui tabel users
        if (Auth::guard('web')->attempt($credentials)) {

            $user = Auth::guard('web')->user();

            if (in_array($user->role, ['admin', 'mandor'])) {

                $request->session()->regenerate();

                if ($user->role === 'admin') {
                    return redirect()->route('dashboard');
                }

                return redirect('/lemburs');
            }

            Auth::guard('web')->logout();
        }

        // Login Tukang melalui tabel tukangs
        if (Auth::guard('tukang')->attempt($credentials)) {

            $tukang = Auth::guard('tukang')->user();

            if ($tukang->status === 'aktif') {

                $request->session()->regenerate();

                return redirect()->route('kehadirans.index');
            }

            Auth::guard('tukang')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akun tukang Anda sedang tidak aktif.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        Auth::guard('tukang')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
