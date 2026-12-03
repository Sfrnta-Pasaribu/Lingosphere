<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GuestAuthController extends Controller
{
    /**
     * Masuk sebagai pengguna tamu (guest).
     */
    public function loginAsGuest(Request $request)
    {
        // 1. Buat akun sementara (temporary guest) di database dengan preferensi bahasa
        $guestNumber = rand(1000, 9999);
        $guest = User::create([
            'name' => 'Guest_' . $guestNumber,
            'email' => 'guest_' . Str::random(6) . '@lingosphere.test',
            'password' => bcrypt(Str::random(16)), // Password acak yang aman
            'role' => 'guest',
            'level' => 1,
            'xp' => 0,
            'streak_count' => 0,
            'ui_language' => $request->input('ui_language', 'en'), 
            'learning_language' => $request->input('learning_language', 'en'), 
        ]);

        // 2. Login-kan user tersebut secara otomatis
        Auth::login($guest);

        // 3. Regenerasi session agar aman
        $request->session()->regenerate();

        // 4. Arahkan ke halaman dashboard
        return redirect()->intended('/dashboard')->with('success', 'Berhasil masuk sebagai Guest!');
    }

    /**
     * Keluar dan hapus akun guest secara permanen dari database.
     */
    public function logout(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Cek apakah user yang logout adalah guest berdasarkan awalan emailnya
        if ($user && str_starts_with($user->email, 'guest_')) {
            $user->delete(); // Hapus permanen dari database
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}