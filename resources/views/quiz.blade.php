@extends('layouts.app')

@section('title', 'Uji Kemampuan - LingoSphere')

@section('content')
<div class="h-full flex flex-col items-center justify-center p-6">
    <div class="text-center space-y-4 max-w-md bg-slate-900 border border-slate-800 p-8 rounded-3xl shadow-xl">
        <div class="w-16 h-16 bg-indigo-600/20 text-indigo-400 rounded-2xl flex items-center justify-center mx-auto text-3xl font-bold">
            🚧
        </div>
        <h1 class="text-xl font-black text-white">Halaman Sedang Disiapkan</h1>
        <p class="text-xs text-slate-400">Fitur uji kemampuan dan kuis ini akan segera kita kembangkan ke tahap berikutnya di LingoSphere!</p>
        <div>
            <a href="{{ route('dashboard') }}" class="inline-block px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs rounded-xl transition-all shadow-lg shadow-indigo-600/30">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
@endsection