<!DOCTYPE html>
<html lang="{{ $language ?? 'id' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>LingoSphere - Latihan Unit {{ $unitId ?? 1 }}</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js untuk interaktivitas dinamis -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-900 text-slate-100 font-sans antialiased flex flex-col min-h-screen">

    <!-- Header / Navigasi Atas -->
    <header class="bg-[#111625] border-b border-slate-800 py-4 px-6 flex justify-between items-center shadow-sm">
        <div class="flex items-center space-x-4">
            <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-white font-bold text-lg transition">✕</a>
            <!-- Progress Bar -->
            <div class="w-48 sm:w-80 bg-slate-800 h-3 rounded-full overflow-hidden">
                <div class="bg-emerald-500 h-full transition-all duration-300" style="width: 25%;"></div>
            </div>
        </div>
        <div class="flex items-center space-x-2 text-amber-400 font-bold">
            <span class="text-xl">⚡</span>
            <span id="user-xp">{{ Auth::user()->xp ?? 0 }} XP</span>
        </div>
    </header>

    <!-- Konten Utama Soal -->
    <main class="flex-1 max-w-2xl w-full mx-auto p-6 flex flex-col justify-center" 
          x-data="{ 
              selectedOption: null, 
              textAnswer: '', 
              questions: {{ isset($questions) ? $questions->toJson() : '[]' }},
              currentIndex: 0,
              feedback: null,
              isChecking: false,
              correctAnswerText: '',
              
              playAudio(text) {
                  if ('speechSynthesis' in window) {
                      let utterance = new SpeechSynthesisUtterance(text);
                      utterance.lang = '{{ $language ?? "en" }}';
                      window.speechSynthesis.speak(utterance);
                  } else {
                      alert('Browser Anda tidak mendukung fitur audio.');
                  }
              },

              async submitAnswer() {
                  let answer = this.questions[this.currentIndex].options ? this.selectedOption : this.textAnswer;
                  if (!answer) {
                      alert('Silakan pilih atau ketik jawaban terlebih dahulu!');
                      return;
                  }

                  this.isChecking = true;
                  const csrfMeta = document.querySelector('meta[name=&quot;csrf-token&quot;]');
                  const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

                  try {
                      let response = await fetch('/lesson/check', {
                          method: 'POST',
                          headers: {
                              'Content-Type': 'application/json',
                              'X-CSRF-TOKEN': csrfToken
                          },
                          body: JSON.stringify({
                              question_id: this.questions[this.currentIndex].id || 1,
                              answer: answer
                          })
                      });

                      let data = await response.json();
                      this.feedback = data.correct ? 'correct' : 'wrong';
                      this.correctAnswerText = data.correct_answer;

                      if (data.correct) {
                          document.getElementById('user-xp').innerText = data.new_xp + ' XP';
                      }
                  } catch (error) {
                      console.error('Error:', error);
                      // Fallback simulasi jika backend belum terhubung sepenuhnya
                      this.feedback = 'correct';
                      this.correctAnswerText = answer;
                  } finally {
                      this.isChecking = false;
                  }
              },

              nextQuestion() {
                  this.feedback = null;
                  this.selectedOption = null;
                  this.textAnswer = '';
                  if (this.currentIndex &lt; this.questions.length - 1) {
                      this.currentIndex++;
                  } else {
                      window.location.href = '{{ route("dashboard") }}';
                  }
              }
          }">

        <!-- Jika Soal Tersedia -->
        <template x-if="questions.length > 0">
            <div class="bg-[#111625] rounded-2xl border border-slate-800 p-8 shadow-lg relative pb-28">
                
                <!-- Tipe Soal & Tombol Suara -->
                <div class="flex justify-between items-center mb-6">
                    <span class="text-xs uppercase tracking-wider font-bold px-3 py-1 bg-indigo-500/20 text-indigo-400 rounded-full" 
                          x-text="questions[currentIndex].type"></span>
                    
                    <button @click="playAudio(questions[currentIndex].question_text)" 
                            class="p-2 bg-slate-800 text-indigo-400 rounded-full hover:bg-slate-700 transition">
                        🔊 Dengar
                    </button>
                </div>

                <!-- Pertanyaan -->
                <h2 class="text-2xl font-bold text-white mb-6" 
                    x-text="questions[currentIndex].question_text"></h2>

                <!-- Pilihan Ganda -->
                <template x-if="questions[currentIndex].options">
                    <div class="grid grid-cols-1 gap-3 mb-8">
                        <template x-for="option in JSON.parse(questions[currentIndex].options)" :key="option">
                            <button @click="if(!feedback) selectedOption = option"
                                    :class="selectedOption === option ? 'border-indigo-500 bg-indigo-500/10 text-white font-semibold' : 'border-slate-800 bg-[#171d2d] text-slate-300 hover:bg-slate-800'"
                                    class="p-4 border-2 rounded-xl text-left transition flex items-center justify-between"
                                    :disabled="feedback !== null">
                                <span x-text="option"></span>
                            </button>
                        </template>
                    </div>
                </template>

                <!-- Input Teks -->
                <template x-if="!questions[currentIndex].options">
                    <div class="mb-8">
                        <input type="text" x-model="textAnswer" placeholder="Ketik jawabanmu di sini..." 
                               :disabled="feedback !== null"
                               class="w-full p-4 bg-[#171d2d] border-2 border-slate-800 rounded-xl focus:outline-none focus:border-indigo-500 text-white placeholder-slate-500">
                    </div>
                </template>

                <!-- Tombol Periksa -->
                <div class="absolute bottom-0 left-0 right-0 p-6 bg-[#111625] border-t border-slate-800/80 rounded-b-2xl flex justify-between items-center"
                     x-show="feedback === null">
                    <div></div>
                    <button @click="submitAnswer()"
                            class="px-8 py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-xl shadow-lg shadow-emerald-600/30 transition">
                        Periksa
                    </button>
                </div>

                <!-- Footer Feedback Box (Benar / Salah) -->
                <div class="absolute bottom-0 left-0 right-0 p-6 rounded-b-2xl flex justify-between items-center transition-all"
                     :class="feedback === 'correct' ? 'bg-emerald-950/90 border-t-2 border-emerald-500 text-emerald-200' : 'bg-rose-950/90 border-t-2 border-rose-500 text-rose-200'"
                     x-show="feedback !== null" x-cloak>
                    <div>
                        <h3 class="font-bold text-lg" x-text="feedback === 'correct' ? 'Hebat sekali! 🎉' : 'Jawaban Kurang Tepat ❌'"></h3>
                        <p class="text-xs mt-0.5 text-slate-300" x-show="feedback === 'wrong'">
                            Jawaban yang benar: <strong x-text="correctAnswerText"></strong>
                        </p>
                    </div>
                    <button @click="nextQuestion()"
                            :class="feedback === 'correct' ? 'bg-emerald-600 hover:bg-emerald-500 shadow-emerald-600/30' : 'bg-rose-600 hover:bg-rose-500 shadow-rose-600/30'"
                            class="px-8 py-3 text-white font-bold rounded-xl shadow-lg transition">
                        Lanjut
                    </button>
                </div>

            </div>
        </template>
    </main>

</body>
</html>