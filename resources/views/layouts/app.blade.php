<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Meta CSRF Token (Penting untuk AJAX / Fetch agar tidak error 419) -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>LingoSphere - @yield('title', 'Belajar Bahasa')</title>
    
    <!-- Script Pendeteksi Tema (Mencegah kedipan saat halaman dimuat) -->
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Tailwind CSS / Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-white flex h-screen overflow-hidden transition-colors duration-200">

    <!-- 1. Sidebar Kiri (Selalu ada di semua halaman utama) -->
    @include('components.sidebar')

    <!-- 2. Area Konten Utama -->
    <main class="flex-1 overflow-y-auto p-8 flex">
        
        <!-- Konten Utama di Tengah -->
        <div class="flex-1">
            @yield('content')
        </div>

        <!-- 3. Sidebar Kanan (Opsional: Hanya muncul jika halaman memanggilnya) -->
        @hasSection('right-sidebar')
            <aside class="w-80 pl-8 hidden xl:block border-l border-slate-200 dark:border-slate-800/60 ml-8">
                @yield('right-sidebar')
            </aside>
        @endif

    </main>

    <!-- Skrip JavaScript Pengaturan Tema -->
    <script>
        // Definisikan fungsi secara global agar bisa dipanggil dari sidebar manapun
        window.changeTheme = function(mode) {
            if (mode === 'system') {
                localStorage.removeItem('theme');
                if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } else {
                localStorage.setItem('theme', mode);
                if (mode === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }
            updateThemeIcon(mode);
        }

        window.updateThemeIcon = function(theme) {
            const iconSpan = document.getElementById('theme-icon');
            if (!iconSpan) return;

            if (theme === 'dark') {
                iconSpan.textContent = '🌙';
            } else if (theme === 'light') {
                iconSpan.textContent = '☀️';
            } else {
                if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    iconSpan.textContent = '🌙';
                } else {
                    iconSpan.textContent = '☀️';
                }
            }
        }

        // Jalankan saat halaman pertama kali dimuat
        document.addEventListener('DOMContentLoaded', () => {
            const savedTheme = localStorage.getItem('theme') || 'system';
            window.updateThemeIcon(savedTheme);
        });
    </script>
</body>
</html>