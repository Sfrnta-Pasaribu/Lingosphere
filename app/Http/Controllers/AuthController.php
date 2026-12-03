<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // 1. Validasi input pendaftaran
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        // 2. Buat user baru ke database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 3. Otomatis login-kan user yang baru mendaftar
        Auth::login($user);
        $request->session()->regenerate();

        // 4. Arahkan ke halaman pemilihan bahasa sesuai alur onboarding
        return redirect()->route('onboarding.language');
    }

    public function login(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Cek kecocokan data login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Cek role untuk pengarahan opsional (admin atau user biasa)
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->intended('/dashboard')->with('success', 'Selamat datang kembali, Admin!');
            }

            return redirect()->intended('/dashboard');
        }

        // Jika gagal login
        return back()->withErrors([
            'email' => 'Email atau kata sandi yang kamu masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Kamu telah berhasil keluar.');
    }
}