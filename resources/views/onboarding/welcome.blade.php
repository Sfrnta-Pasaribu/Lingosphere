<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LingoSphere - Cara seru belajar bahasa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-800 font-sans min-h-screen flex flex-col justify-between">

    <!-- Header / Navbar Atas -->
    <header class="w-full py-6 px-8 flex justify-between items-center max-w-7xl mx-auto">
        <!-- Logo -->
        <div class="flex items-center space-x-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo LingoSphere" class="w-14 h-14 object-cover rounded-2xl shadow-md border border-slate-700/60">
            <span class="text-2xl font-black tracking-tight text-slate-900">lingosphere</span>
        </div>

        <!-- Dropdown Site Language Dinamis dari Database -->
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.away="open = false" class="flex items-center space-x-2 text-xs font-black text-slate-500 hover:text-slate-800 uppercase tracking-wider focus:outline-none bg-transparent border-0 p-0 transition cursor-pointer">
                <span>SITE LANGUAGE: <strong class="text-indigo-600">{{ isset($currentLanguage) ? $currentLanguage->name : 'ENGLISH' }}</strong></span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Menu Dropdown Berisi Daftar Bahasa dari Database -->
            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50" style="display: none;">
                
                @foreach($languages as $lang)
                    <a href="{{ route('language.switch', $lang->code) }}" class="flex items-center space-x-3 px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 uppercase tracking-wider transition">
                        <img src="{{ $lang->flag_url }}" alt="{{ $lang->name }}" class="w-6 h-4 object-cover rounded shadow-sm border border-slate-200">
                        <span>{{ $lang->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1 flex flex-col lg:flex-row items-center justify-center px-6 max-w-7xl mx-auto w-full gap-12 py-12">
        <div class="flex-1 flex justify-center items-center">
            <img src="{{ asset('images/gambar_awal.png') }}" alt="Ilustrasi Selamat Datang" class="w-full max-w-md h-auto object-contain mix-blend-darken">
        </div>

        <div class="flex-1 flex flex-col items-center lg:items-start text-center lg:text-left space-y-6">
            <!-- Judul Menggunakan Terjemahan Laravel -->
            <h1 class="text-3xl md:text-5xl font-black text-slate-900 leading-tight">
                {{ __('welcome.title') }}
            </h1>
            
            <div class="flex flex-col w-full max-w-sm space-y-4 pt-4">
                <!-- Tombol Get Started Menggunakan Terjemahan Laravel -->
                <a href="{{ route('register') }}" class="w-full py-4 bg-lime-500 hover:bg-lime-600 text-slate-900 font-black text-center rounded-2xl shadow-lg shadow-lime-500/30 transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                    {{ __('welcome.get_started') }}
                </a>

                <!-- Tombol Login Menggunakan Terjemahan Laravel -->
                <a href="{{ route('login') }}" class="w-full py-4 bg-white border-2 border-slate-200 hover:bg-slate-50 text-indigo-600 font-black text-center rounded-2xl transition-all">
                    {{ __('welcome.have_account') }}
                </a>
            </div>
        </div>
    </main>

    <!-- Footer Pilihan Bahasa Bawah (Slider Carousel, Non-clickable & Tanpa Hover) -->
    <footer class="w-full bg-white border-t border-slate-200 py-5 px-6" 
            x-data="{
                languages: @js($languages),
                currentIndex: 0,
                get visibleCount() {
                    if (window.innerWidth < 640) return 2;  // HP kecil tampilkan 2
                    if (window.innerWidth < 1024) return 4; // Tablet tampilkan 4
                    return 6;                              // Layar besar tampilkan 6
                },
                next() {
                    this.currentIndex = (this.currentIndex + 1) % this.languages.length;
                },
                prev() {
                    this.currentIndex = (this.currentIndex - 1 + this.languages.length) % this.languages.length;
                },
                get displayedLanguages() {
                    let result = [];
                    for (let i = 0; i < Math.min(this.visibleCount, this.languages.length); i++) {
                        let index = (this.currentIndex + i) % this.languages.length;
                        result.push(this.languages[index]);
                    }
                    return result;
                }
            }">
        
        <div class="max-w-6xl mx-auto flex items-center justify-between" style="gap: 20px;">
            
            <!-- Tombol Panah Kiri -->
            <button @click="prev()" type="button" class="text-slate-400 hover:text-indigo-600 transition p-2 cursor-pointer focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <!-- Daftar Bahasa: Menggunakan <div> (Tidak bisa diklik & Tanpa Efek Hover) -->
            <div class="flex-1 flex justify-center items-center overflow-hidden" style="gap: 32px;">
                <template x-for="lang in displayedLanguages" :key="lang.id">
                    <div class="flex items-center text-slate-600 whitespace-nowrap select-none">
                        <img :src="lang.flag_url" :alt="lang.name" class="w-8 h-6 object-cover rounded-md shadow-sm border border-slate-100" style="margin-right: 10px;">
                        <span class="text-xs font-extrabold uppercase tracking-wider" x-text="lang.name"></span>
                    </div>
                </template>
            </div>

            <!-- Tombol Panah Kanan -->
            <button @click="next()" type="button" class="text-slate-400 hover:text-indigo-600 transition p-2 cursor-pointer focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>

        </div>
    </footer>

</body>
</html>