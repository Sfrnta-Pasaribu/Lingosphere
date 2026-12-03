<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LingoSphere - Pilih Bahasa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 font-sans min-h-screen flex flex-col justify-between">

    <!-- Header -->
    <header class="w-full py-6 px-8 flex justify-between items-center max-w-7xl mx-auto">
        <a href="{{ url('/') }}" class="flex items-center space-x-2">
            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-black text-xl shadow-lg shadow-indigo-600/30">
                LS
            </div>
            <span class="text-2xl font-black tracking-tight text-slate-900">lingosphere</span>
        </a>
        <div class="text-sm font-bold text-slate-500 uppercase tracking-wider">
            Bahasa Situs: Bahasa Indonesia
        </div>
    </header>

    <!-- Konten Pilihan Bahasa -->
    <main class="flex-1 max-w-5xl mx-auto px-6 py-8 w-full flex flex-col items-center">
        <h1 class="text-3xl md:text-4xl font-black text-slate-900 text-center mb-10">
            Aku ingin belajar...
        </h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 w-full">
            <!-- Pilihan 1: Bahasa Inggris -->
            <a href="{{ route('register') }}" class="p-6 bg-white border-2 border-slate-200 hover:border-indigo-500 rounded-2xl flex flex-col items-center text-center shadow-sm hover:shadow-md transition-all group">
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-3xl mb-4 group-hover:scale-110 transition-transform">
                    🇺🇸
                </div>
                <h2 class="font-black text-slate-800 text-lg mb-1">Bahasa Inggris</h2>
                <p class="text-xs font-semibold text-slate-400">11 jt pelajar</p>
            </a>

            <!-- Pilihan 2: Bahasa Jepang -->
            <a href="{{ route('register') }}" class="p-6 bg-white border-2 border-slate-200 hover:border-indigo-500 rounded-2xl flex flex-col items-center text-center shadow-sm hover:shadow-md transition-all group">
                <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center text-3xl mb-4 group-hover:scale-110 transition-transform">
                    🇯🇵
                </div>
                <h2 class="font-black text-slate-800 text-lg mb-1">Bahasa Jepang</h2>
                <p class="text-xs font-semibold text-slate-400">2,11 jt pelajar</p>
            </a>

            <!-- Pilihan 3: Bahasa China -->
            <a href="{{ route('register') }}" class="p-6 bg-white border-2 border-slate-200 hover:border-indigo-500 rounded-2xl flex flex-col items-center text-center shadow-sm hover:shadow-md transition-all group">
                <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center text-3xl mb-4 group-hover:scale-110 transition-transform">
                    🇨🇳
                </div>
                <h2 class="font-black text-slate-800 text-lg mb-1">Bahasa China</h2>
                <p class="text-xs font-semibold text-slate-400">1,55 jt pelajar</p>
            </a>

            <!-- Pilihan 4: Bahasa Korea -->
            <a href="{{ route('register') }}" class="p-6 bg-white border-2 border-slate-200 hover:border-indigo-500 rounded-2xl flex flex-col items-center text-center shadow-sm hover:shadow-md transition-all group">
                <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center text-3xl mb-4 group-hover:scale-110 transition-transform">
                    🇰🇷
                </div>
                <h2 class="font-black text-slate-800 text-lg mb-1">Bahasa Korea</h2>
                <p class="text-xs font-semibold text-slate-400">1,28 jt pelajar</p>
            </a>
        </div>
    </main>

</body>
</html>