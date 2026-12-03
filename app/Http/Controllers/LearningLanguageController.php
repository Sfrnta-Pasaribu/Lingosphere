<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Language;
use Illuminate\Support\Facades\Auth;

class LearningLanguageController extends Controller
{
    public function switch(Request $request, $code)
    {
        // Cek apakah bahasa tersedia dan aktif di database
        $language = Language::where('code', $code)->where('is_active', true)->first();

        if ($language) {
            $user = Auth::user();
            if ($user) {
                // Update bahasa target belajar user di database
                $user->language = $code;
                $user->save();
            }
        }

        return redirect()->back()->with('success', 'Bahasa pembelajaran berhasil diubah!');
    }
}