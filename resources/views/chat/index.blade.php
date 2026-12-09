@extends('layouts.app')

@section('title', 'Sahabat Tani')
@section('page_title', 'Sahabat Tani — Asisten AI Pertanian')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 h-[calc(100vh-11rem)] min-h-[540px]">

    <!-- Panel Kiri: Riwayat Chat AI -->
    <div class="lg:col-span-4 xl:col-span-3 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700/80 flex flex-col overflow-hidden shadow-sm">
        <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 space-y-3">
            <a href="{{ route('chat.index', ['new' => 1]) }}"
               class="w-full py-2.5 px-4 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-sm shadow-md shadow-primary-600/20 flex items-center justify-center gap-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Chat Baru (New Chat)</span>
            </a>

            <div class="flex items-center justify-between px-1">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Riwayat Chat ({{ $sessions->count() }})</span>

                @if ($sessions->isNotEmpty())
                    <form action="{{ route('chat.clear') }}" method="POST"
                          onsubmit="return confirm('Hapus seluruh riwayat chat AI Anda? Tindakan ini tidak dapat dibatalkan.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-500 hover:text-rose-600 dark:text-rose-400 transition">
                            Hapus Semua
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-3 space-y-1.5">
            @forelse ($sessions as $session)
                @php
                    $isActive = $activeSession && $activeSession->id === $session->id;
                @endphp
                <div class="group flex items-center gap-2 rounded-xl px-3 py-2.5 transition {{ $isActive ? 'bg-primary-50 dark:bg-primary-950/40 border border-primary-200 dark:border-primary-800/60' : 'hover:bg-slate-100 dark:hover:bg-slate-700/50 border border-transparent' }}">
                    <a href="{{ route('chat.index', ['session' => $session->id]) }}" class="flex-1 min-w-0">
                        <p class="text-sm font-semibold truncate {{ $isActive ? 'text-primary-700 dark:text-emerald-400' : 'text-slate-700 dark:text-slate-200' }}">
                            {{ $session->title }}
                        </p>
                        <p class="text-[11px] text-slate-400 mt-0.5">
                            {{ $session->messages_count }} pesan · {{ $session->updated_at->diffForHumans() }}
                        </p>
                    </a>

                    <form action="{{ route('chat.destroy', $session) }}" method="POST"
                          onsubmit="return confirm('Hapus riwayat chat ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" title="Hapus chat ini"
                                class="p-1.5 rounded-lg text-slate-400 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition opacity-80 group-hover:opacity-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            @empty
                <div class="text-center py-10 px-4">
                    <p class="text-xs text-slate-400 dark:text-slate-500">Belum ada riwayat percakapan. Mulai konsultasi pertama Anda di sebelah kanan!</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Panel Kanan: Ruang Percakapan AI -->
    <div class="lg:col-span-8 xl:col-span-9 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700/80 flex flex-col overflow-hidden shadow-sm"
         x-data="{
            sending: false,
            message: '',
            setPrompt(text) {
                this.message = text;
                this.$nextTick(() => this.$refs.chatInput.focus());
            }
         }">

        <!-- Header Chat -->
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700/80 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white truncate">
                        {{ $activeSession ? $activeSession->title : 'Percakapan Baru — Sahabat Tani' }}
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Tanya seputar hama, penyakit sayuran, pemupukan, dan perawatan lahan
                    </p>
                </div>
            </div>

            @if ($activeSession)
                <form action="{{ route('chat.destroy', $activeSession) }}" method="POST"
                      onsubmit="return confirm('Hapus percakapan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 dark:hover:bg-rose-900/50 transition flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        <span>Hapus Chat</span>
                    </button>
                </form>
            @endif
        </div>

        <!-- Daftar Pesan -->
        <div id="chatMessagesContainer" class="flex-1 overflow-y-auto p-6 space-y-5 bg-slate-50/50 dark:bg-slate-900/30">
            @if ($activeSession && $activeSession->messages->isNotEmpty())
                @foreach ($activeSession->messages as $msg)
                    @if ($msg->role === 'user')
                        <div class="flex justify-end">
                            <div class="max-w-[82%] sm:max-w-[70%] bg-primary-600 text-white rounded-2xl rounded-br-sm px-4 py-3 shadow-sm">
                                <p class="text-sm whitespace-pre-line leading-relaxed">{{ $msg->content }}</p>
                                <p class="text-[10px] text-primary-100/80 mt-1.5 text-right">
                                    {{ $msg->created_at->format('H:i') }}
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="flex justify-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs flex-shrink-0 mt-1">
                                ST
                            </div>
                            <div class="max-w-[85%] sm:max-w-[75%] bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 rounded-2xl rounded-tl-sm px-4 py-3 shadow-sm">
                                <p class="text-sm whitespace-pre-line leading-relaxed">{{ $msg->content }}</p>
                                <p class="text-[10px] text-slate-400 mt-1.5">
                                    Sahabat Tani · {{ $msg->created_at->format('H:i') }}
                                </p>
                            </div>
                        </div>
                    @endif
                @endforeach
            @else
                <div class="h-full flex flex-col items-center justify-center text-center max-w-lg mx-auto py-8">
                    <div class="w-16 h-16 rounded-2xl bg-primary-50 dark:bg-primary-950/50 text-primary-600 dark:text-emerald-400 flex items-center justify-center mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Mulai Konsultasi dengan Sahabat Tani</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">
                        Tanyakan apa saja mengenai gejala penyakit tanaman, pengendalian hama organik, dosis pupuk, atau tips perawatan sayuran Anda.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 w-full text-left">
                        <button type="button" @click="setPrompt('Bagaimana cara mengatasi daun cabai yang keriting dan menguning?')"
                                class="p-3 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-primary-500 text-xs font-medium text-slate-700 dark:text-slate-300 transition">
                            🌶️ Cara atasi daun cabai keriting & menguning?
                        </button>
                        <button type="button" @click="setPrompt('Apa pupuk organik terbaik untuk tanaman tomat agar berbuah lebat?')"
                                class="p-3 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-primary-500 text-xs font-medium text-slate-700 dark:text-slate-300 transition">
                            🍅 Pupuk organik terbaik untuk tomat?
                        </button>
                        <button type="button" @click="setPrompt('Bagaimana mencegah hama ulat grayak pada sawi pakcoy tanpa pestisida kimia?')"
                                class="p-3 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-primary-500 text-xs font-medium text-slate-700 dark:text-slate-300 transition">
                            🥬 Cegah ulat grayak pada pakcoy secara organik?
                        </button>
                        <button type="button" @click="setPrompt('Berapa jarak tanam ideal untuk bayam hijau dan kangkung di bedengan?')"
                                class="p-3 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-primary-500 text-xs font-medium text-slate-700 dark:text-slate-300 transition">
                            🌿 Jarak tanam ideal bayam & kangkung?
                        </button>
                    </div>
                </div>
            @endif
        </div>

        <!-- Form Kirim Pesan -->
        <div class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-white dark:bg-slate-800">
            <form action="{{ route('chat.send') }}" method="POST" @submit="sending = true" class="flex items-end gap-3">
                @csrf
                @if ($activeSession)
                    <input type="hidden" name="session_id" value="{{ $activeSession->id }}">
                @endif

                <div class="flex-1">
                    <textarea name="message" x-ref="chatInput" x-model="message" rows="2" required maxlength="2000"
                              @keydown.enter.prevent="if(!$event.shiftKey && message.trim().length >= 2) { $el.form.requestSubmit(); }"
                              placeholder="Tulis pertanyaan pertanian Anda di sini... (Tekan Enter untuk kirim)"
                              class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 px-4 py-2.5 text-sm text-slate-800 dark:text-slate-100 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 outline-none resize-none transition"></textarea>
                    @error('message')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" :disabled="sending || message.trim().length < 2"
                        class="h-11 px-5 rounded-xl bg-primary-600 hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold text-sm shadow-md shadow-primary-600/20 flex items-center gap-2 transition flex-shrink-0">
                    <span x-show="!sending">Kirim</span>
                    <span x-show="sending" x-cloak>Mengirim...</span>
                    <svg x-show="!sending" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const container = document.getElementById('chatMessagesContainer');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    });
</script>
@endsection
