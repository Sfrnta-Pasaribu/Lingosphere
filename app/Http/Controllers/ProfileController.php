<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Language;
use App\Models\UserLanguage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Menampilkan halaman profil beserta data progres bahasa
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Mengatur bahasa sistem yang aktif berdasarkan data user yang sedang login
        if ($user) {
            app()->setLocale($user->ui_language ?? 'id');
        }

        // Ambil daftar bahasa aktif dari database
        $languages = Language::where('is_active', true)->get();

        // Pastikan setiap bahasa aktif memiliki catatan progres untuk user ini
        foreach ($languages as $lang) {
            UserLanguage::firstOrCreate(
                ['user_id' => $user->id, 'language_code' => $lang->code],
                ['level' => 1, 'xp' => 0]
            );
        }

        // Ambil data progres user berdasarkan kodenya
        $userProgress = UserLanguage::where('user_id', $user->id)->get()->keyBy('language_code');

        return view('profil', compact('user', 'languages', 'userProgress'));
    }

    // Menyimpan perubahan bahasa sistem & target belajar
    public function updateLanguage(Request $request)
    {
        $request->validate([
            'ui_language' => 'required|string|max:5',
            'learning_language' => 'required|string|max:5',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->ui_language = $request->ui_language;
        $user->learning_language = $request->learning_language;
        $user->save();

        // Pastikan record progres untuk bahasa pembelajaran yang baru juga tersedia
        UserLanguage::firstOrCreate(
            ['user_id' => $user->id, 'language_code' => $user->learning_language],
            ['level' => 1, 'xp' => 0]
        );

        // Langsung terapkan bahasa baru pada session/aplikasi saat itu juga
        app()->setLocale($user->ui_language);

        return redirect()->back()->with('success', 'Preferensi bahasa berhasil diperbarui!');
    }
}