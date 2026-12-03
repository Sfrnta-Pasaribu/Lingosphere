@extends('layouts.app')

@section('title', __('profile.title'))

@section('content')
<div class="w-full max-w-4xl space-y-6 mx-auto pb-10">
    
    <!-- Notifikasi Sukses -->
    @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 p-4 rounded-2xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- User Profile Banner Card -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 flex flex-col md:flex-row items-center justify-between shadow-lg">
        <div class="flex items-center space-x-5 mb-4 md:mb-0">
            <div class="w-24 h-24 bg-gradient-to-tr from-amber-500 to-indigo-600 rounded-2xl flex items-center justify-center text-4xl font-black text-white shadow-inner">
                {{ strtoupper(substr($user->name ?? 'S', 0, 1)) }}
            </div>
            <div>
                <h1 class="text-2xl font-black text-white">{{ $user->name ?? 'Sofranta Pasaribu' }}</h1>
                <p class="text-xs text-slate-400 mt-0.5">{{ __('profile.joined') }}</p>
                <div class="flex flex-wrap gap-2 mt-3">
                    <span class="px-3 py-1 bg-slate-800 border border-slate-700 text-xs rounded-lg font-bold text-indigo-400">
                        {{ __('profile.active_lang') }}: {{ strtoupper($user->learning_language ?? 'en') }}
                    </span>
                    <span class="px-3 py-1 bg-slate-800 border border-slate-700 text-xs rounded-lg font-bold text-amber-400">
                        {{ __('profile.role') }}: {{ ucfirst($user->role ?? 'user') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- KARTU 1: PENGATURAN BAHASA -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl">
        <div class="flex items-center space-x-3 mb-2">
            <span class="text-2xl">🌐</span>
            <h2 class="text-lg font-bold text-white">{{ __('profile.lang_settings') }}</h2>
        </div>
        <p class="text-xs text-slate-400 mb-6">{{ __('profile.lang_desc') }}</p>

        <form action="{{ route('profile.language.update') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Bahasa Sistem (Antarmuka Web) -->
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-2">{{ __('profile.ui_lang_label') }}</label>
                <select name="ui_language" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">
                    @foreach($languages as $lang)
                        <option value="{{ $lang->code }}" {{ ($user->ui_language ?? '') == $lang->code ? 'selected' : '' }}>
                            {{ strtoupper($lang->code) }} - {{ $lang->name }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-500 mt-1">{{ __('profile.ui_lang_desc') }}</p>
            </div>

            <!-- Bahasa yang Ingin Dipelajari -->
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-2">{{ __('profile.learning_lang_label') }}</label>
                <select name="learning_language" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500">
                    @foreach($languages as $lang)
                        <option value="{{ $lang->code }}" {{ ($user->learning_language ?? '') == $lang->code ? 'selected' : '' }}>
                            {{ strtoupper($lang->code) }} - {{ $lang->name }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-500 mt-1">{{ __('profile.learning_lang_desc') }}</p>
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-800">
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl font-bold text-sm transition shadow-lg shadow-indigo-600/30">
                    {{ __('profile.save_btn') }}
                </button>
            </div>
        </form>
    </div>

    <!-- KARTU 2: PROGRES PER BAHASA -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl space-y-4">
        <div class="flex items-center space-x-3 mb-1">
            <span class="text-2xl">📊</span>
            <h2 class="text-lg font-bold text-white">{{ __('profile.progress_title') }}</h2>
        </div>
        <p class="text-xs text-slate-400 mb-4">{{ __('profile.progress_desc') }}</p>

        <div class="space-y-3">
            @foreach($languages as $lang)
                @php
                    $prog = $userProgress[$lang->code] ?? null;
                    $isActive = ($user->learning_language ?? '') == $lang->code;
                @endphp
                <div class="flex items-center justify-between p-4 bg-slate-800/60 border {{ $isActive ? 'border-indigo-500/50 bg-indigo-950/20' : 'border-slate-700/60' }} rounded-2xl">
                    <div class="flex items-center space-x-4">
                        <span class="text-lg font-extrabold uppercase bg-slate-700 px-3 py-2 rounded-xl text-slate-200">
                            {{ $lang->code }}
                        </span>
                        <div>
                            <div class="flex items-center space-x-2">
                                <h4 class="font-bold text-white">{{ $lang->name }}</h4>
                                @if($isActive)
                                    <span class="bg-indigo-600/30 text-indigo-400 text-xs font-bold px-2 py-0.5 rounded-full border border-indigo-500/30">{{ __('profile.current_learning_badge') }}</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-400 mt-0.5">
                                Level {{ $prog->level ?? 1 }} • {{ $prog->xp ?? 0 }} XP
                            </p>
                        </div>
                    </div>

                    <!-- Tombol Cepat Pindah Bahasa -->
                    <form action="{{ route('profile.language.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="learning_language" value="{{ $lang->code }}">
                        <input type="hidden" name="ui_language" value="{{ $user->ui_language ?? 'id' }}">
                        <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 rounded-xl font-bold text-xs transition">
                            {{ $isActive ? __('profile.select_btn') : __('profile.choose_btn') }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Statistik Cards -->
    <div>
        <h2 class="text-lg font-bold text-white mb-4">{{ __('profile.stats_title') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl flex items-center space-x-4">
                <div class="text-3xl text-orange-500">🔥</div>
                <div>
                    <p class="text-2xl font-black text-white">{{ $user->streak_count ?? 0 }}</p>
                    <p class="text-xs text-slate-400">{{ __('profile.streak_label') }}</p>
                </div>
            </div>
            <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl flex items-center space-x-4">
                <div class="text-3xl text-amber-400">⚡</div>
                <div>
                    <p class="text-2xl font-black text-white">{{ $user->xp ?? 3772 }}</p>
                    <p class="text-xs text-slate-400">{{ __('profile.total_xp') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Belajar & Grafik -->
    <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl space-y-4">
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-bold text-white">{{ __('profile.learning_stats_title') }}</h2>
            <select class="bg-slate-800 border border-slate-700 text-xs text-slate-300 font-semibold rounded-xl px-3 py-2 outline-none">
                <option>{{ __('profile.last_7_days') }}</option>
                <option>{{ __('profile.last_30_days') }}</option>
            </select>
        </div>
        <div class="h-36 flex items-end justify-between pt-6 border-t border-slate-800 px-4">
            <div class="w-8 bg-indigo-600/30 hover:bg-indigo-600/50 rounded-t-lg h-12 transition"></div>
            <div class="w-8 bg-indigo-600/30 hover:bg-indigo-600/50 rounded-t-lg h-20 transition"></div>
            <div class="w-8 bg-indigo-600/30 hover:bg-indigo-600/50 rounded-t-lg h-8 transition"></div>
            <div class="w-8 bg-indigo-600/30 hover:bg-indigo-600/50 rounded-t-lg h-28 transition"></div>
            <div class="w-8 bg-indigo-600 rounded-t-lg h-32 transition shadow-lg shadow-indigo-600/30"></div>
            <div class="w-8 bg-indigo-600/30 hover:bg-indigo-600/50 rounded-t-lg h-16 transition"></div>
            <div class="w-8 bg-indigo-600/30 hover:bg-indigo-600/50 rounded-t-lg h-24 transition"></div>
        </div>
    </div>

    <!-- Pencapaian / Achievements -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-white">{{ __('profile.achievements_title') }}</h2>
            <a href="#" class="text-xs text-indigo-400 font-bold hover:underline">{{ __('profile.view_all') }}</a>
        </div>
        <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-amber-500/20 rounded-xl flex items-center justify-center text-2xl">🏆</div>
                <div>
                    <h3 class="font-bold text-sm text-white">{{ __('profile.achievement_name') }}</h3>
                    <p class="text-xs text-slate-400 mt-0.5">{{ __('profile.achievement_desc') }}</p>
                </div>
            </div>
            <span class="text-xs font-bold text-slate-400">58/75</span>
        </div>
    </div>

</div>
@endsection