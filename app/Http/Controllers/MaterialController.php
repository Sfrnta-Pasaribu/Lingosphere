<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;
use Illuminate\Support\Facades\App;

class MaterialController extends Controller
{
    public function index()
    {
        // Ambil bahasa aktif user (default 'id' atau sesuai session/database)
        $locale = App::getLocale();

        // Ambil data unit beserta lessons-nya dari database
        $units = Unit::with('lessons')->orderBy('order')->get();

        return view('study-materials', compact('units'));
    }
}