<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LingoSphere - Masuk Akun</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 text-white font-sans min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-slate-800/80 backdrop-blur-xl border border-slate-700/60 p-8 rounded-3xl shadow-2xl relative">
        <!-- Tombol Kembali -->
        <a href="{{ url('/') }}" class="absolute top-6 left-6 text-slate-400 hover:text-white font-bold text-xl">
            ✕
        </a>

        <div class="text-center mb-8 pt-4">
            <div class="flex justify-center mb-6 pt-4">
                <img src="{{ asset('images/logo.png') }}" alt="Logo LingoSphere" class="w-14 h-14 object-cover rounded-2xl shadow-md border border-slate-700/60">
            </div>
            <h1 class="text-2xl font-black text-white tracking-tight mb-2">Selamat datang kembali!</h1>
            <p class="text-sm text-slate-400">Masukkan akun terdaftar untuk melanjutkan progress</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-500/10 border border-red-500/30 text-red-400 text-xs rounded-xl font-medium">
                Email atau kata sandi yang kamu masukkan salah.
            </div>
        @endif

        <form method="POST" action="{{ route('login.process') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm" placeholder="nama@email.com">
            </div>

            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Kata Sandi</label>
                    <a href="#" class="text-xs font-bold text-indigo-400 hover:underline">Lupa sandi?</a>
                </div>
                <input type="password" name="password" required class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm" placeholder="••••••••">
            </div>

            <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-500 text-white font-black rounded-2xl shadow-lg shadow-indigo-600/30 transition-all mt-2">
                Masuk Akun
            </button>
        </form>

        <div class="text-center mt-6">
            <span class="text-xs text-slate-400">Belum punya akun? </span>
            <a href="{{ route('register') }}" class="text-xs font-bold text-indigo-400 hover:underline">Daftar sekarang</a>
        </div>
    </div>

</body>
</html>