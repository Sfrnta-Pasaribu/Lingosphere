<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LingoSphere - Buat Akun Baru</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 text-white font-sans min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-slate-800/80 backdrop-blur-xl border border-slate-700/60 p-8 rounded-3xl shadow-2xl relative">
        <!-- Tombol Tutup / Kembali ke Welcome -->
        <a href="{{ url('/') }}" class="absolute top-6 left-6 text-slate-400 hover:text-white font-bold text-xl">
            ✕
        </a>

        <div class="text-center mb-8 pt-4 relative">
            <!-- Logo Gambar LingoSphere (Diberi mx-auto agar berada di tengah) -->
            <!-- Logo LingoSphere (Di tengah, proporsional, sudut melengkung) -->
            <div class="flex justify-center mb-6 pt-4">
                <img src="{{ asset('images/logo.png') }}" alt="Logo LingoSphere" class="w-14 h-14 object-cover rounded-2xl shadow-md border border-slate-700/60">
            </div>
            
            <h1 class="text-2xl font-black text-white tracking-tight mb-2">Buat Profilmu</h1>
            <p class="text-sm text-slate-400">Daftar untuk menyimpan progress belajar bahasamu</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-500/10 border border-red-500/30 text-red-400 text-xs rounded-xl font-medium">
                Terjadi kesalahan pada data yang kamu masukkan. Periksa kembali.
            </div>
        @endif

        <!-- Form Pendaftaran / Register -->
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Nama</label>
                <input type="text" name="name" required class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm" placeholder="Nama lengkapmu">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm" placeholder="nama@email.com">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Kata Sandi</label>
                <input type="password" name="password" required class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm" placeholder="Minimal 8 karakter">
            </div>

            <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-500 text-white font-black rounded-2xl shadow-lg shadow-indigo-600/30 transition-all mt-2">
                Buat Akun
            </button>
        </form>

        <div class="relative flex py-5 items-center">
            <div class="flex-grow border-t border-slate-700"></div>
            <span class="flex-shrink mx-4 text-xs font-bold text-slate-500 uppercase">Atau</span>
            <div class="flex-grow border-t border-slate-700"></div>
        </div>

        <!-- Tombol Masuk sebagai Guest (Background Hijau Solid, Tanpa Emoji) -->
        @if (Route::has('login.guest'))
            <form action="{{ route('login.guest') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-4 bg-emerald-600 hover:bg-emerald-500 text-white font-black rounded-2xl shadow-lg shadow-emerald-600/30 transition-all text-sm text-center">
                    Coba Sebagai Guest
                </button>
            </form>
        @else
            <a href="{{ url('/dashboard') }}" class="block w-full py-4 bg-emerald-600 hover:bg-emerald-500 text-white font-black rounded-2xl shadow-lg shadow-emerald-600/30 transition-all text-sm text-center">
                Coba Sebagai Guest
            </a>
        @endif
        <p class="text-[11px] text-center text-slate-500 mt-2">*Akses instan tanpa daftar. Progress akan terhapus setelah sesi selesai.</p>

        <!-- Tautan ke Halaman Masuk Akun Lama -->
        <div class="text-center mt-6">
            <span class="text-xs text-slate-400">Sudah punya akun? </span>
            <a href="{{ route('login') }}" class="text-xs font-bold text-indigo-400 hover:underline">Masuk</a>
        </div>
    </div>

</body>
</html>