@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header with CTA -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-slate-100 tracking-tight">Forum Komunitas & Konsultasi Pakar</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Diskusikan kendala budidaya tanaman dan dapatkan verifikasi solusi dari pakar agronomis</p>
        </div>
        <a href="{{ route('forum.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs shadow-md transition self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Buat Diskusi Baru</span>
        </a>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm space-y-4 transition">
        <form method="GET" action="{{ route('forum.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <input type="text" name="q" value="{{ request('q') }}"
                       class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-primary-500 focus:outline-none"
                       placeholder="Cari topik diskusi pertanian...">
                <svg class="w-4 h-4 text-slate-400 dark:text-slate-500 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <button type="submit" class="px-5 py-2 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-xs font-bold text-slate-700 dark:text-slate-200 transition">
                Cari
            </button>
        </form>

        <!-- Vegetable Tabs -->
        <div class="flex flex-wrap gap-2 pt-2 border-t border-slate-100 dark:border-slate-700">
            <a href="{{ route('forum.index') }}" 
               class="px-3 py-1 rounded-xl text-xs font-bold transition {{ !request('vegetable_id') ? 'bg-primary-600 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-600' }}">
                Semua Topik
            </a>
            @foreach($vegetables as $crop)
                <a href="{{ route('forum.index', ['vegetable_id' => $crop->id]) }}" 
                   class="px-3 py-1 rounded-xl text-xs font-bold transition {{ request('vegetable_id') == $crop->id ? 'bg-primary-600 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-600' }}">
                    {{ $crop->name }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Posts Feed -->
    @if($posts->isEmpty())
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-12 text-center border border-slate-100 dark:border-slate-700 shadow-sm">
            <div class="text-4xl mb-3">💬</div>
            <h4 class="text-base font-bold text-slate-800 dark:text-slate-100">Belum Ada Topik Diskusi</h4>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 max-w-sm mx-auto">
                Mulai percakapan baru atau tanyakan gejala penyakit yang Anda temukan di lahan kepada komunitas dan pakar.
            </p>
            <div class="mt-4">
                <a href="{{ route('forum.create') }}" class="px-4 py-2 rounded-xl bg-primary-600 text-xs font-bold text-white hover:bg-primary-700">
                    Mulai Diskusi Sekarang
                </a>
            </div>
        </div>
    @else
        <div class="space-y-4">
            @foreach($posts as $post)
                <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700 shadow-sm hover:shadow-md transition">
                    <div class="flex items-start justify-between gap-4 mb-3">
                        <!-- Author & Meta -->
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-primary-100 dark:bg-primary-950/60 text-primary-700 dark:text-primary-300 font-bold flex items-center justify-center text-sm flex-shrink-0">
                                {{ strtoupper(substr($post->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-bold text-slate-900 dark:text-slate-100">{{ $post->user->name }}</span>
                                    @if($post->user->isPakar())
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 dark:bg-amber-950/70 text-amber-800 dark:text-amber-300">
                                            Pakar
                                        </span>
                                    @elseif($post->user->isAdmin())
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 dark:bg-purple-950/70 text-purple-800 dark:text-purple-300">
                                            Admin
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300">
                                            Petani
                                        </span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-400 dark:text-slate-500">
                                    {{ $post->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>

                        <!-- Crop Badge -->
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-primary-50 dark:bg-primary-950/60 text-primary-700 dark:text-primary-300 border border-primary-100 dark:border-primary-800">
                            {{ $post->vegetable->name }}
                        </span>
                    </div>

                    <!-- Post Title & Content Snippet -->
                    <a href="{{ route('forum.show', $post) }}" class="block group">
                        <h3 class="text-base font-bold text-slate-900 dark:text-slate-100 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition">
                            {{ $post->title }}
                        </h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 mt-2 line-clamp-2 leading-relaxed">
                            {{ $post->content }}
                        </p>
                    </a>

                    <!-- Diagnosis Attachment Banner (if any) -->
                    @if($post->diagnosis)
                        <div class="mt-3 p-2.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-700 flex items-center gap-3 text-xs">
                            <img src="{{ asset('storage/' . $post->diagnosis->image_path) }}" 
                                 alt="Lampiran Scan" 
                                 class="w-10 h-10 rounded-lg object-cover bg-slate-200 dark:bg-slate-700"
                                 onerror="this.src='https://placehold.co/60x60?text=Scan';">
                            <div class="overflow-hidden flex-1">
                                <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider block">Lampiran Diagnosa AI:</span>
                                <span class="font-bold text-slate-800 dark:text-slate-200 truncate block">{{ $post->diagnosis->detected_disease_name }}</span>
                            </div>
                            <span class="text-[11px] text-primary-600 dark:text-primary-400 font-bold">Akurasi {{ $post->diagnosis->confidence_score }}%</span>
                        </div>
                    @endif

                    <!-- Footer: Comments count & Verified status -->
                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-3">
                            <span class="flex items-center gap-1.5 font-semibold text-slate-500 dark:text-slate-400">
                                <svg class="w-4 h-4 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                <span>{{ $post->comments_count }} Balasan</span>
                            </span>

                            @php
                                $hasVerified = $post->comments->contains('is_verified_solution', true);
                            @endphp
                            @if($hasVerified)
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/60 px-2 py-0.5 rounded-full border border-emerald-200 dark:border-emerald-800">
                                    <span>✓</span> Solusi Terverifikasi Pakar
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('forum.show', $post) }}" class="font-bold text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300">
                            Buka Diskusi &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $posts->links() }}
        </div>
    @endif
</div>
@endsection
