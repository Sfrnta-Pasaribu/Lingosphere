<!-- SIDEBAR NAVIGATION -->
<aside class="w-64 border-r border-slate-200 dark:border-slate-800 flex flex-col justify-between p-4 bg-white/80 dark:bg-slate-900/50 backdrop-blur-xl transition-colors duration-200">
    <div class="space-y-6">
        <div class="flex items-center space-x-3 px-2">
            <img src="{{ asset('images/logo.png') }}" alt="Logo LingoSphere" class="w-14 h-14 object-cover rounded-2xl shadow-md border border-slate-200 dark:border-slate-700/60">
            <span class="font-bold text-xl tracking-wide text-slate-900 dark:text-white">lingosphere</span>
        </div>

        <nav class="space-y-1">
            <!-- Menu Belajar -->
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-3 py-3 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600/15 dark:bg-indigo-600/25 text-indigo-600 dark:text-indigo-400 font-bold border border-indigo-500/30' : 'hover:bg-slate-100 dark:hover:bg-slate-800/60 text-slate-600 dark:text-slate-400 font-medium' }}">
                <span>🏠</span> <span>{{ __('sidebar.belajar') }}</span>
            </a>

            <!-- Menu Roleplay -->
            <a href="{{ route('roleplay') }}" class="flex items-center space-x-3 px-3 py-3 rounded-xl transition {{ request()->routeIs('roleplay*') ? 'bg-indigo-600/15 dark:bg-indigo-600/25 text-indigo-600 dark:text-indigo-400 font-bold border border-indigo-500/30' : 'hover:bg-slate-100 dark:hover:bg-slate-800/60 text-slate-600 dark:text-slate-400 font-medium' }}">
                <span>🎭</span> <span>{{ __('sidebar.roleplay') }}</span>
            </a>

            <!-- Menu Uji Kemampuan -->
            <a href="{{ route('quiz') }}" class="flex items-center space-x-3 px-3 py-3 rounded-xl transition {{ request()->routeIs('quiz*') ? 'bg-indigo-600/15 dark:bg-indigo-600/25 text-indigo-600 dark:text-indigo-400 font-bold border border-indigo-500/30' : 'hover:bg-slate-100 dark:hover:bg-slate-800/60 text-slate-600 dark:text-slate-400 font-medium' }}">
                <span>⚡</span> <span>{{ __('sidebar.uji_kemampuan') }}</span>
            </a>

            <!-- Menu Chat Tutor AI -->
            <a href="{{ route('ai') }}" class="flex items-center space-x-3 px-3 py-3 rounded-xl transition {{ request()->routeIs('ai*') ? 'bg-indigo-600/15 dark:bg-indigo-600/25 text-indigo-600 dark:text-indigo-400 font-bold border border-indigo-500/30' : 'hover:bg-slate-100 dark:hover:bg-slate-800/60 text-slate-600 dark:text-slate-400 font-medium' }}">
                <span>🤖</span> <span>{{ __('sidebar.ai_chat') }}</span>
            </a>

            <!-- Menu Profil -->
            <a href="{{ route('profil') }}" class="flex items-center space-x-3 px-3 py-3 rounded-xl transition {{ request()->routeIs('profil*') ? 'bg-indigo-600/15 dark:bg-indigo-600/25 text-indigo-600 dark:text-indigo-400 font-bold border border-indigo-500/30' : 'hover:bg-slate-100 dark:hover:bg-slate-800/60 text-slate-600 dark:text-slate-400 font-medium' }}">
                <span>👤</span> <span>{{ __('sidebar.profil') }}</span>
            </a>
        </nav>
    </div>

    <!-- Bagian Bawah: Menu Ganti Tema & Keluar -->
    <div class="space-y-2">
        
        <!-- Wadah group dengan padding bawah lebih besar agar jembatan kursor aman -->
        <div class="relative group pb-2">
            
            <!-- Menu Pilihan (Menggunakan pb-2 tambahan agar menyatu sempurna tanpa celah kosong) -->
            <div class="absolute bottom-full left-0 pb-2 w-full hidden group-hover:block z-50">
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl py-2">
                    <button onclick="changeTheme('light')" class="w-full text-left px-4 py-2.5 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center space-x-3 transition">
                        <span>☀️</span>
                        <span>{{ __('sidebar.terang') }}</span>
                    </button>
                    
                    <button onclick="changeTheme('dark')" class="w-full text-left px-4 py-2.5 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center space-x-3 transition">
                        <span>🌙</span>
                        <span>{{ __('sidebar.gelap') }}</span>
                    </button>
                    
                    <button onclick="changeTheme('system')" class="w-full text-left px-4 py-2.5 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center space-x-3 transition">
                        <span>💻</span>
                        <span>{{ __('sidebar.sistem') }}</span>
                    </button>
                </div>
            </div>

            <!-- Tombol Pemicu -->
            <div class="w-full flex items-center justify-between px-3 py-3 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800/60 text-slate-600 dark:text-slate-400 font-medium transition cursor-pointer">
                <div class="flex items-center space-x-3">
                    <span id="theme-icon">🌙</span> 
                    <span>{{ __('sidebar.mode_tampilan') }}</span>
                </div>
                <span class="text-xs text-slate-400 group-hover:rotate-180 transition-transform">▼</span>
            </div>

        </div>

        <!-- Tombol Keluar -->
        <form method="POST" action="{{ route('logout') }}">            
            @csrf
            <button type="submit" class="w-full flex items-center space-x-3 px-3 py-3 rounded-xl hover:bg-red-500/10 text-red-500 dark:text-red-400 font-medium transition">
                <span>🚪</span> <span>{{ __('sidebar.keluar') }}</span>
            </button>
        </form>
    </div>
</aside>