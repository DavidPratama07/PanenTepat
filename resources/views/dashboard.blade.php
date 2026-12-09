@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-primary-700 via-primary-600 to-emerald-600 p-6 sm:p-8 text-white shadow-xl shadow-primary-700/20">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-block px-3 py-1 rounded-full bg-white/20 backdrop-blur-sm text-xs font-bold uppercase tracking-wider mb-3">
                🌿 Monitoring Kesehatan Tanaman Hortikultura
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Halo, {{ Auth::user()->name }}!
            </h2>
            <p class="mt-2 text-sm sm:text-base text-primary-50 leading-relaxed">
                Pantau kondisi 5 komoditas sayuran unggulan Anda (Cabai Merah, Tomat, Sawi Pakcoy, Kangkung, Terong). Deteksi serangan jamur, bakteri, hama, dan virus sedini mungkin dengan bantuan AI Terpadu.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('diagnoses.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white text-primary-700 hover:bg-primary-50 font-bold text-sm shadow-md transition transform active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Mulai Pindai Tanaman Baru</span>
                </a>
                <a href="{{ route('forum.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-800/60 hover:bg-primary-800 text-white font-semibold text-sm backdrop-blur-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    <span>Diskusi Komunitas Tani</span>
                </a>
            </div>
        </div>

        <!-- Decorative background elements -->
        <div class="absolute -right-8 -bottom-10 opacity-15 pointer-events-none">
            <svg class="w-80 h-80" viewBox="0 0 200 200" fill="currentColor">
                <path d="M40,160 C30,120 40,80 80,40 C120,30 160,40 180,80 C200,120 180,160 140,180 C100,200 50,200 40,160 Z" />
            </svg>
        </div>
    </div>

    <!-- 4 KPI Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <!-- Total Scan -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-5 sm:p-6 border border-slate-100 dark:border-slate-700/80 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-400">Total Scan</span>
                <div class="w-10 h-10 rounded-2xl bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 flex items-center justify-center text-lg">
                    📊
                </div>
            </div>
            <div class="text-3xl font-black text-slate-900 dark:text-white">{{ number_format($totalScans) }}</div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Diagnosis visual tanaman</p>
        </div>

        <!-- Tanaman Sakit -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-5 sm:p-6 border border-slate-100 dark:border-slate-700/80 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-rose-500 dark:text-rose-400">Tanaman Sakit</span>
                <div class="w-10 h-10 rounded-2xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center text-lg">
                    ⚠️
                </div>
            </div>
            <div class="text-3xl font-black text-rose-600 dark:text-rose-400">{{ number_format($sakitCount) }}</div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Perlu isolasi & tindakan</p>
        </div>

        <!-- Dalam Perawatan -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-5 sm:p-6 border border-slate-100 dark:border-slate-700/80 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-500 dark:text-amber-400">Dalam Perawatan</span>
                <div class="w-10 h-10 rounded-2xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center text-lg">
                    🧪
                </div>
            </div>
            <div class="text-3xl font-black text-amber-600 dark:text-amber-400">{{ number_format($dalamPerawatanCount) }}</div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Sedang proses pemulihan</p>
        </div>

        <!-- Sembuh / Sehat -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-5 sm:p-6 border border-slate-100 dark:border-slate-700/80 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Sembuh / Sehat</span>
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-lg">
                    🌱
                </div>
            </div>
            <div class="text-3xl font-black text-emerald-600 dark:text-emerald-400">{{ number_format($sembuhCount) }}</div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Tanaman sehat & produktif</p>
        </div>
    </div>

    <!-- 5 Vegetable Crops Grid -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700/80 shadow-sm">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Komoditas Sayuran Budidaya</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Pilih komoditas untuk memulai pemindaian atau melihat ensiklopedia penyakit</p>
            </div>
            <a href="{{ route('encyclopedia.index') }}" class="text-xs font-bold text-primary-600 dark:text-emerald-400 hover:underline">
                Lihat Ensiklopedia &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @php
                $cropIcons = [
                    'Cabai Merah' => '🌶️',
                    'Tomat' => '🍅',
                    'Sawi Pakcoy' => '🥬',
                    'Kangkung' => '🌿',
                    'Terong' => '🍆',
                ];
            @endphp
            @foreach($vegetables as $crop)
                <div class="rounded-2xl border border-slate-100 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-700/40 p-4 hover:border-primary-300 dark:hover:border-emerald-500 transition flex flex-col justify-between">
                    <div>
                        <div class="text-3xl mb-2">{{ $cropIcons[$crop->name] ?? '🌱' }}</div>
                        <h4 class="font-bold text-slate-800 dark:text-white text-sm">{{ $crop->name }}</h4>
                        <p class="text-[11px] text-slate-400 italic">{{ $crop->scientific_name }}</p>
                        <div class="mt-2 flex items-center gap-2 text-[11px] text-slate-500 dark:text-slate-400">
                            <span>Siklus: <strong>{{ $crop->harvest_cycle_days }} hr</strong></span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-200/60 dark:border-slate-600 flex items-center justify-between text-xs">
                        <span class="text-slate-500 dark:text-slate-400 font-medium">{{ $crop->diagnoses_count }} Scan</span>
                        <a href="{{ route('diagnoses.create', ['vegetable_id' => $crop->id]) }}" class="font-bold text-primary-600 dark:text-emerald-400 hover:underline">
                            Scan +
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Diagnoses List -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700/80 shadow-sm">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Riwayat Pemindaian Terkini</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Pemeriksaan visual daun & tajuk tanaman terakhir Anda</p>
            </div>
            <a href="{{ route('diagnoses.index') }}" class="text-xs font-bold text-primary-600 dark:text-emerald-400 hover:underline">
                Lihat Semua ({{ $totalScans }}) &rarr;
            </a>
        </div>

        @if($recentDiagnoses->isEmpty())
            <div class="text-center py-12 px-4 border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-2xl">
                <div class="text-4xl mb-3">📸</div>
                <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300">Belum Ada Riwayat Pemindaian</h4>
                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                    Ambil foto daun atau tanaman sayur Anda yang tampak bergejala untuk dideteksi oleh AI.
                </p>
                <a href="{{ route('diagnoses.create') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs shadow transition">
                    Pindai Tanaman Sekarang
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($recentDiagnoses as $diag)
                    <div class="rounded-2xl border border-slate-200/80 dark:border-slate-700 overflow-hidden hover:shadow-md transition flex flex-col justify-between bg-white dark:bg-slate-900/50">
                        <div class="p-4">
                            <div class="flex items-start gap-3">
                                <img src="{{ asset('storage/' . $diag->image_path) }}" 
                                     alt="Scan {{ $diag->vegetable->name }}" 
                                     class="w-16 h-16 rounded-xl object-cover bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 flex-shrink-0"
                                     onerror="this.src='https://placehold.co/100x100?text=Scan';">
                                <div class="overflow-hidden flex-1">
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <span class="text-xs font-bold text-primary-700 dark:text-emerald-300 bg-primary-50 dark:bg-emerald-950/60 px-2 py-0.5 rounded-md">
                                            {{ $diag->vegetable->name }}
                                        </span>
                                        @if($diag->plant_block_name)
                                            <span class="text-[10px] text-slate-400 dark:text-slate-400 truncate">
                                                {{ $diag->plant_block_name }}
                                            </span>
                                        @endif
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-900 dark:text-white truncate" title="{{ $diag->detected_disease_name }}">
                                        {{ $diag->detected_disease_name }}
                                    </h4>
                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                        Akurasi: <span class="font-bold text-slate-700 dark:text-slate-200">{{ $diag->confidence_score }}%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="px-4 py-3 bg-slate-50 dark:bg-slate-800/80 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs">
                            @if($diag->recovery_status === 'sembuh')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300">
                                    <span>✓</span> Sembuh / Sehat
                                </span>
                            @elseif($diag->recovery_status === 'dalam_perawatan')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300">
                                    <span>⏳</span> Dalam Perawatan
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300">
                                    <span>⚠️</span> Sakit
                                </span>
                            @endif

                            <a href="{{ route('diagnoses.show', $diag) }}" class="font-bold text-primary-600 dark:text-emerald-400 hover:underline">
                                Rincian &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
