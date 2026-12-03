@extends('layouts.app')

@section('title', __('ai.title'))

@section('content')
<!-- Wrapper Utama Halaman AI (Mengisi penuh tinggi area kanan tanpa meluber) -->
<div class="h-full flex flex-col bg-[#0b0f19] overflow-hidden">
    
    <!-- Header Chat (Tetap di atas, tidak ikut ter-scroll) -->
    <header class="px-8 py-4 bg-[#111625] border-b border-slate-800/80 flex justify-between items-center shrink-0">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-indigo-600/20 text-indigo-400 flex items-center justify-center font-bold text-lg">🤖</div>
            <div>
                <h1 class="text-sm font-bold text-white">AI Tutor LingoSphere</h1>
                <p class="text-[10px] text-emerald-400 flex items-center gap-1.5 font-medium">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> {{ __('ai.subtitle') }}
                </p>
            </div>
        </div>
        <a href="{{ route('dashboard') }}" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-300 rounded-lg transition">
            {{ __('ai.back_btn') }}
        </a>
    </header>

    <!-- Kotak Percakapan / Area Chat yang Bisa Di-scroll -->
    <div id="chat-container" class="flex-1 overflow-y-auto p-6 space-y-4">
        <!-- Pesan sambutan statis dihapus, diganti dengan AI Greeting otomatis -->
    </div>

    <!-- Form Input Pesan (Diam di bawah, tidak ikut bergerak saat di-scroll) -->
    <div class="p-4 bg-[#111625] border-t border-slate-800/80 shrink-0">
        <form id="chat-form" class="flex items-center space-x-3 max-w-4xl mx-auto">
            <input type="text" id="user-input" placeholder="{{ __('ai.placeholder') }}" autocomplete="off" required
                class="flex-1 bg-[#171d2d] border border-slate-800 rounded-xl px-4 py-3 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 transition shadow-inner">
            <button type="submit" id="send-button"
                class="px-5 py-3 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl shadow-lg shadow-indigo-600/30 transition flex items-center gap-2 shrink-0">
                <span>{{ __('ai.send_btn') }}</span> <span>➔</span>
            </button>
        </form>
    </div>
</div>

<!-- Script JavaScript untuk Menangani AJAX Chat & Auto Greeting -->
<script>
    const chatContainer = document.getElementById('chat-container');
    const chatForm = document.getElementById('chat-form');
    const userInput = document.getElementById('user-input');
    const sendButton = document.getElementById('send-button');

    const langEmpty = "{{ __('ai.empty_reply') }}";
    const langErrorConn = "{{ __('ai.error_conn') }}";
    const langThinking = "{{ __('ai.thinking') }}";

    // Panggil salam awal dari AI saat halaman pertama kali dimuat
    document.addEventListener('DOMContentLoaded', async () => {
        await fetchAiGreeting();
    });

    async function fetchAiGreeting() {
        const loadingId = appendLoadingIndicator();
        try {
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

            // Kirim pesan khusus pemicu salam awal ke backend
            const response = await fetch('/ai-tutor/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ message: "Halo, berikan sapaan pembuka perkenalan dirimu sebagai AI Tutor LingoSphere kepada mahasiswa sesuai bahasa sistem." })
            });

            const data = await response.json();
            document.getElementById(loadingId).remove();

            if (data.reply) {
                appendMessage(data.reply, 'ai');
            } else {
                appendMessage(langEmpty, 'ai');
            }
        } catch (error) {
            const loadingEl = document.getElementById(loadingId);
            if (loadingEl) loadingEl.remove();
            // Fallback jika gagal terhubung
            appendMessage("Halo! 👋 Saya adalah AI Tutor pribadimu di LingoSphere. Ada yang bisa saya bantu hari ini?", 'ai');
        }
    }

    chatForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const message = userInput.value.trim();
        if (!message) return;

        appendMessage(message, 'user');
        userInput.value = '';
        userInput.disabled = true;
        sendButton.disabled = true;

        const loadingId = appendLoadingIndicator();

        try {
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

            const response = await fetch('/ai-tutor/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ message: message })
            });

            const data = await response.json();
            document.getElementById(loadingId).remove();

            if (data.reply) {
                appendMessage(data.reply, 'ai');
            } else {
                appendMessage(langEmpty, 'ai');
            }
        } catch (error) {
            const loadingEl = document.getElementById(loadingId);
            if (loadingEl) loadingEl.remove();
            appendMessage(langErrorConn + error.message, 'ai');
        } finally {
            userInput.disabled = false;
            sendButton.disabled = false;
            userInput.focus();
        }
    });

    function appendMessage(text, sender) {
        const isUser = sender === 'user';
        const wrapper = document.createElement('div');
        wrapper.className = `flex items-start space-x-3 ${isUser ? 'flex-row-reverse space-x-reverse' : ''}`;

        const avatar = document.createElement('div');
        avatar.className = `w-8 h-8 rounded-lg flex items-center justify-center font-bold text-xs shrink-0 shadow-md ${isUser ? 'bg-purple-600 text-white' : 'bg-indigo-600 text-white'}`;
        avatar.textContent = isUser ? 'S' : 'AI';

        const bubble = document.createElement('div');
        bubble.className = `border rounded-2xl p-4 max-w-xl text-xs leading-relaxed shadow-md ${isUser ? 'bg-indigo-600/20 border-indigo-500/30 text-white' : 'bg-[#111625] border-slate-800 text-slate-200'}`;
        bubble.innerHTML = text.replace(/\n/g, '<br>');

        wrapper.appendChild(avatar);
        wrapper.appendChild(bubble);
        chatContainer.appendChild(wrapper);
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    function appendLoadingIndicator() {
        const id = 'loading-' + Date.now();
        const wrapper = document.createElement('div');
        wrapper.id = id;
        wrapper.className = 'flex items-start space-x-3';

        const avatar = document.createElement('div');
        avatar.className = 'w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-md';
        avatar.textContent = 'AI';

        const bubble = document.createElement('div');
        bubble.className = 'bg-[#111625] border border-slate-800 rounded-2xl p-4 text-xs text-slate-400 shadow-md flex items-center gap-2';
        bubble.innerHTML = `<span class="animate-pulse">${langThinking}</span>`;

        wrapper.appendChild(avatar);
        wrapper.appendChild(bubble);
        chatContainer.appendChild(wrapper);
        chatContainer.scrollTop = chatContainer.scrollHeight;
        return id;
    }
</script>
@endsection