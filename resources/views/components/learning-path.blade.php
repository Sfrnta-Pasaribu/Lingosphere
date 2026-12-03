<!-- Jalur Belajar Tengah (Background petak/kotak gelap dihilangkan) -->
<div class="w-full flex flex-col items-center py-6 px-4">
    
    <h1 class="text-3xl font-extrabold text-white mb-8 text-center">Jalur Belajar LingoSphere</h1>

    @if(isset($sections) && $sections->count() > 0)
        @foreach($sections as $section)
            <!-- Header Bagian (Section) -->
            <div class="w-full max-w-lg bg-teal-600 rounded-2xl p-6 shadow-lg mb-8 flex justify-between items-center">
                <div>
                    <span class="text-xs font-black uppercase tracking-wider bg-teal-800/40 px-2 py-1 rounded text-teal-100">
                        Bagian {{ $section->order }}
                    </span>
                    <h2 class="text-xl font-bold text-white mt-1">{{ $section->title }}</h2>
                    <p class="text-sm text-teal-100 mt-1">{{ $section->description }}</p>
                </div>
            </div>

            <!-- Path Nodes Berdasarkan Unit dari Database -->
            <div class="flex flex-col items-center space-y-4 mb-16 w-full max-w-lg">
                @foreach($section->units as $index => $unit)
                    @php
                        // Mengatur pola zig-zag sederhana (kiri, tengah, kanan)
                        $translateClass = '';
                        if ($index % 3 == 1) {
                            $translateClass = 'translate-x-12';
                        } elseif ($index % 3 == 2) {
                            $translateClass = '-translate-x-12';
                        }
                    @endphp

                    <div class="relative flex flex-col items-center transition transform hover:scale-110 {{ $translateClass }}">
                        @if($index == 0 && $section->order == 1)
                            <span class="absolute -top-7 bg-slate-800 text-xs font-bold text-white px-2.5 py-1 rounded-full border border-slate-700 shadow animate-bounce z-20">
                                {{ __('learning.start') }} Mula
                            </span>
                        @endif

                        <!-- Tombol Unit yang terhubung ke LessonController menggunakan nama route 'lesson.show' -->
                        <a href="{{ route('lesson.show', ['language' => $unit->language_code, 'unitId' => $unit->id]) }}" 
                           class="w-20 h-20 bg-green-500 hover:bg-green-400 rounded-full flex flex-col items-center justify-center shadow-lg shadow-green-500/40 text-white font-bold transition cursor-pointer z-10 relative border-4 border-green-400">
                            <span class="text-2xl">⭐</span>
                            <span class="text-xs mt-0.5">U.{{ $unit->order }}</span>
                        </a>
                    </div>

                    <!-- Keterangan Judul Unit -->
                    <div class="text-center mb-4 {{ $translateClass }}">
                        <span class="text-xs font-semibold text-slate-300 bg-slate-800/80 px-3 py-1 rounded-full shadow-sm border border-slate-700">
                            {{ $unit->title }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endforeach
    @else
        <div class="text-center text-slate-400 py-10">
            <p>Belum ada data kurikulum atau section yang tersedia.</p>
        </div>
    @endif

</div>