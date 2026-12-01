@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb -->
    <div>
        <a href="{{ route('forum.index') }}" class="text-xs font-bold text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 flex items-center gap-1 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Linimasa Forum
        </a>
    </div>

    <!-- Main Post Card -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 border border-slate-100 dark:border-slate-700 shadow-sm space-y-6 transition">
        <!-- Post Header -->
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-primary-100 dark:bg-primary-950/60 text-primary-700 dark:text-primary-300 font-bold flex items-center justify-center text-base flex-shrink-0">
                    {{ strtoupper(substr($post->user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-base font-bold text-slate-900 dark:text-slate-100">{{ $post->user->name }}</span>
                        @if($post->user->isPakar())
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 dark:bg-amber-950/70 text-amber-800 dark:text-amber-300">
                                Pakar
                            </span>
                        @elseif($post->user->isAdmin())
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-purple-100 dark:bg-purple-950/70 text-purple-800 dark:text-purple-300">
                                Admin
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-50 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300">
                                Petani
                            </span>
                        @endif
                    </div>
                    <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                        Diterbitkan {{ $post->created_at->format('d M Y, H:i') }} WIB ({{ $post->created_at->diffForHumans() }})
                    </div>
                </div>
            </div>

            <span class="px-3 py-1 rounded-full text-xs font-bold bg-primary-50 dark:bg-primary-950/60 text-primary-700 dark:text-primary-300 border border-primary-100 dark:border-primary-800">
                {{ $post->vegetable->name }}
            </span>
        </div>

        <!-- Title & Content -->
        <div>
            <h2 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-slate-100 leading-snug">
                {{ $post->title }}
            </h2>
            <div class="mt-4 text-sm text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line">
                {{ $post->content }}
            </div>
        </div>

        <!-- Attached Diagnosis Card (if any) -->
        @if($post->diagnosis)
            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <img src="{{ asset('storage/' . $post->diagnosis->image_path) }}" 
                         alt="Foto Diagnosis" 
                         class="w-16 h-16 rounded-xl object-cover bg-slate-200 dark:bg-slate-700 flex-shrink-0"
                         onerror="this.src='https://placehold.co/100x100?text=Scan';">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-primary-700 dark:text-primary-400 block">Lampiran Hasil Diagnosa AI</span>
                        <h4 class="text-sm font-bold text-slate-900 dark:text-slate-100">{{ $post->diagnosis->detected_disease_name }}</h4>
                        <div class="text-xs text-slate-500 dark:text-slate-400">
                            Akurasi: <span class="font-bold text-slate-700 dark:text-slate-300">{{ $post->diagnosis->confidence_score }}%</span>
                            @if($post->diagnosis->plant_block_name)
                                &bull; Blok: {{ $post->diagnosis->plant_block_name }}
                            @endif
                        </div>
                    </div>
                </div>
                <a href="{{ route('diagnoses.show', $post->diagnosis) }}" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 hover:bg-slate-100 dark:hover:bg-slate-600 text-xs font-bold text-slate-700 dark:text-slate-200 transition text-center shadow-sm">
                    Lihat Hasil Scan Lengkap &rarr;
                </a>
            </div>
        @endif
    </div>

    <!-- Comments Section -->
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100">
                Tanggapan & Diskusi ({{ $post->comments->count() }})
            </h3>
            @if(Auth::user()->isPakar() || Auth::user()->isAdmin())
                <span class="text-xs font-bold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/60 px-2.5 py-1 rounded-full border border-amber-200 dark:border-amber-800">
                    🔬 Anda login sebagai Pakar: Anda dapat memverifikasi solusi yang tepat.
                </span>
            @endif
        </div>

        @if($post->comments->isEmpty())
            <div class="bg-white dark:bg-slate-800 rounded-3xl p-8 text-center border border-slate-100 dark:border-slate-700 shadow-sm">
                <p class="text-xs text-slate-400 dark:text-slate-500">Belum ada balasan pada diskusi ini. Jadilah yang pertama memberikan saran penanganan!</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($post->comments as $comment)
                    <div class="rounded-3xl p-6 transition {{ $comment->is_verified_solution ? 'bg-emerald-50/60 dark:bg-emerald-950/40 border-2 border-emerald-400 dark:border-emerald-600 shadow-md shadow-emerald-500/10' : 'bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-sm' }}">
                        <!-- Comment Header -->
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full {{ $comment->user->isPakar() ? 'bg-amber-100 dark:bg-amber-950/70 text-amber-800 dark:text-amber-300' : 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300' }} font-bold flex items-center justify-center text-xs flex-shrink-0">
                                    {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-bold text-slate-900 dark:text-slate-100">{{ $comment->user->name }}</span>
                                        @if($comment->user->isPakar())
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 dark:bg-amber-950/70 text-amber-800 dark:text-amber-300">
                                                🔬 Pakar Tanaman
                                            </span>
                                        @elseif($comment->user->isAdmin())
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 dark:bg-purple-950/70 text-purple-800 dark:text-purple-300">
                                                🛡️ Admin
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                                                Petani
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">
                                        {{ $comment->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>

                            <!-- Verified Badge -->
                            @if($comment->is_verified_solution)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-600 text-white shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Solusi Terverifikasi Pakar</span>
                                </span>
                            @endif
                        </div>

                        <!-- Comment Body -->
                        <div class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line pl-12">
                            {{ $comment->comment }}
                        </div>

                        <!-- Pakar Verification Button -->
                        @if(Auth::user()->isPakar() || Auth::user()->isAdmin())
                            <div class="mt-4 pt-3 border-t border-slate-200/60 dark:border-slate-700 flex justify-end">
                                <form method="POST" action="{{ route('forum.comments.verify', $comment) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $comment->is_verified_solution ? 'bg-rose-100 dark:bg-rose-950/70 hover:bg-rose-200 text-rose-800 dark:text-rose-300' : 'bg-emerald-100 dark:bg-emerald-950/70 hover:bg-emerald-200 text-emerald-800 dark:text-emerald-300' }}">
                                        @if($comment->is_verified_solution)
                                            <span>✕ Batalkan Status Verifikasi</span>
                                        @else
                                            <span>✓ Tandai sebagai Solusi Terverifikasi</span>
                                        @endif
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Add Comment Form -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 border border-slate-100 dark:border-slate-700 shadow-sm transition">
            <h4 class="text-sm font-bold text-slate-900 dark:text-slate-100 mb-3">Tulis Balasan / Solusi Penanganan</h4>
            <form method="POST" action="{{ route('forum.comments.store', $post) }}" class="space-y-4">
                @csrf
                <div>
                    <textarea name="comment" rows="4" required
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500"
                              placeholder="Ketik tanggapan Anda, pengalaman penanganan serupa, atau anjuran dosis..."></textarea>
                    @error('comment')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs shadow-md transition">
                        Kirim Balasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
