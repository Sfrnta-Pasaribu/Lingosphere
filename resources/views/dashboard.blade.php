@extends('layouts.app')

@section('title', __('dashboard.daily_target'))

@section('content')
    <!-- PERBAIKAN: Teruskan variabel $sections ke dalam komponen learning-path -->
    @include('components.learning-path', ['sections' => $sections ?? collect()])
@endsection

@section('right-sidebar')
@php
    $currentLang = Auth::user()->learning_language ?? 'en';
@endphp
<!-- RIGHT STATS SIDEBAR (Khusus Halaman Belajar) -->
<div class="space-y-6">
    <!-- Top Icons Bar -->
    <div class="flex justify-around items-center bg-white dark:bg-slate-900 p-3 rounded-xl border border-slate-200 dark:border-slate-800 text-sm font-bold shadow-sm transition-colors duration-200">
        <span class="flex items-center space-x-1 uppercase text-slate-700 dark:text-slate-200">{{ $currentLang }}</span>
        <span class="flex items-center space-x-1 text-orange-500 dark:text-orange-400">🔥 1</span>
        <span class="flex items-center space-x-1 text-rose-600 dark:text-rose-500">❤️ 5</span>
    </div>

    <!-- Target Belajar Harian -->
    <div class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 shadow-sm space-y-3 transition-colors duration-200">
        <div class="flex justify-between items-center">
            <h3 class="font-bold text-sm text-slate-900 dark:text-white">{{ __('dashboard.daily_target') }}</h3>
        </div>
        <div class="space-y-2">
            <div class="flex justify-between text-xs font-semibold text-slate-500 dark:text-slate-400">
                <span>0 / 30 {{ __('dashboard.minutes') }}</span>
                <span class="text-indigo-600 dark:text-indigo-400">30 {{ __('dashboard.minutes') }}</span>
            </div>
            <div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-3 overflow-hidden">
                <div class="bg-indigo-600 dark:bg-indigo-500 h-full w-0 rounded-full"></div>
            </div>
        </div>
        <a href="{{ route('lesson.show', ['language' => $currentLang, 'unitId' => 1]) }}" class="block w-full text-center py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl font-bold text-xs transition shadow-md shadow-indigo-600/20">
            {{ __('dashboard.start_learn') }}
        </a>
    </div>

    <!-- Daily Quests Card -->
    <div class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 shadow-sm transition-colors duration-200">
        <div class="flex justify-between items-center mb-3">
            <h3 class="font-bold text-sm text-slate-900 dark:text-white">{{ __('dashboard.daily_quests') }}</h3>
            <a href="#" class="text-xs text-indigo-600 dark:text-indigo-400 font-bold hover:underline">{{ __('dashboard.view_all') }}</a>
        </div>
        <div class="space-y-2">
            <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('dashboard.earn_xp') }}</p>
            <div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-3 overflow-hidden">
                <div class="bg-amber-400 h-full w-full rounded-full"></div>
            </div>
        </div>
    </div>

    <!-- Leaderboard Banner -->
    <div class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 shadow-sm space-y-3 transition-colors duration-200">
        <h3 class="font-bold text-sm text-slate-900 dark:text-white">{{ __('dashboard.leaderboard_title') }}</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('dashboard.leaderboard_desc') }}</p>
    </div>
</div>
@endsection