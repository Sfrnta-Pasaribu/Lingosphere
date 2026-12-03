<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Language;
use Illuminate\Support\Facades\Auth;

class LocaleController extends Controller
{
    public function switch(Request $request, $code)
    {
        // Cek apakah bahasa tersedia dan aktif di database
        $language = Language::where('code', $code)->where('is_active', true)->first();

        if ($language) {
            // 1. Simpan ke dalam session Laravel
            session(['locale' => $code]);
            session()->save(); 

            // 2. Simpan juga ke database user yang sedang login (jika ada)
            $user = Auth::user();
            if ($user) {
                $user->language = $code;
                $user->save();
            }
        }

        return redirect()->back();
    }
}