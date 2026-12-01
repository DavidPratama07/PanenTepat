@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header with CTA -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-slate-100 tracking-tight">Riwayat Diagnosa Tanaman</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Daftar rekaman deteksi kesehatan tanaman dan status pemulihan lahan Anda</p>
        </div>
        <a href="{{ route('diagnoses.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs shadow-md transition self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Pindai Tanaman Baru</span>
        </a>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm transition">
        <form method="GET" action="{{ route('diagnoses.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <!-- Vegetable Filter -->
            <div>
                <label for="vegetable_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Komoditas</label>
                <select name="vegetable_id" id="vegetable_id" onchange="this.form.submit()" 
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-primary-500 focus:outline-none">
                    <option value="">Semua Sayuran (5)</option>
                    @foreach($vegetables as $crop)
                        <option value="{{ $crop->id }}" {{ request('vegetable_id') == $crop->id ? 'selected' : '' }}>
                            {{ $crop->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Recovery Status Filter -->
            <div>
                <label for="recovery_status" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Status Pemulihan</label>
                <select name="recovery_status" id="recovery_status" onchange="this.form.submit()"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-primary-500 focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="sakit" {{ request('recovery_status') == 'sakit' ? 'selected' : '' }}>⚠️ Sakit</option>
                    <option value="dalam_perawatan" {{ request('recovery_status') == 'dalam_perawatan' ? 'selected' : '' }}>⏳ Dalam Perawatan</option>
                    <option value="sembuh" {{ request('recovery_status') == 'sembuh' ? 'selected' : '' }}>✓ Sembuh / Sehat</option>
                </select>
            </div>

            <!-- Healthy/Diseased Filter -->
            <div>
                <label for="status" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Kondisi Awal</label>
                <select name="status" id="status" onchange="this.form.submit()"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-primary-500 focus:outline-none">
                    <option value="">Semua Kondisi</option>
                    <option value="diseased" {{ request('status') == 'diseased' ? 'selected' : '' }}>Terdeteksi Sakit</option>
                    <option value="healthy" {{ request('status') == 'healthy' ? 'selected' : '' }}>Terdiagnosis Sehat</option>
                </select>
            </div>

            <!-- Reset / Action -->
            <div class="flex items-end">
                @if(request()->hasAny(['vegetable_id', 'recovery_status', 'status']))
                    <a href="{{ route('diagnoses.index') }}" class="w-full text-center px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-600 hover:bg-slate-50 dark:hover:bg-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 transition">
                        Reset Filter
                    </a>
                @else
                    <button type="submit" class="w-full px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-xs font-bold text-slate-700 dark:text-slate-200 transition">
                        Terapkan
                    </button>
                @endif
            </div>
        </form>
    </div>

    <!-- Diagnoses Grid -->
    @if($diagnoses->isEmpty())
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-12 text-center border border-slate-100 dark:border-slate-700 shadow-sm">
            <div class="text-4xl mb-3">🔍</div>
            <h4 class="text-base font-bold text-slate-800 dark:text-slate-100">Tidak Ditemukan Riwayat Diagnosa</h4>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 max-w-sm mx-auto">
                Tidak ada data diagnosa yang cocok dengan kriteria filter saat ini.
            </p>
            <div class="mt-4 flex justify-center gap-3">
                <a href="{{ route('diagnoses.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-600 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700">
                    Hapus Filter
                </a>
                <a href="{{ route('diagnoses.create') }}" class="px-4 py-2 rounded-xl bg-primary-600 text-xs font-bold text-white hover:bg-primary-700">
                    Pindai Baru
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($diagnoses as $diag)
                <div class="bg-white dark:bg-slate-800 rounded-3xl overflow-hidden border border-slate-100 dark:border-slate-700 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <!-- Thumbnail Header -->
                        <div class="relative h-48 bg-slate-900 overflow-hidden">
                            <img src="{{ asset('storage/' . $diag->image_path) }}" 
                                 alt="{{ $diag->detected_disease_name }}" 
                                 class="w-full h-full object-cover object-center hover:scale-105 transition duration-300"
                                 onerror="this.src='https://placehold.co/400x300?text=Scan';">
                            
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white/95 dark:bg-slate-900/90 text-primary-800 dark:text-primary-300 shadow-sm backdrop-blur-sm">
                                    {{ $diag->vegetable->name }}
                                </span>
                                @if($diag->plant_block_name)
                                    <span class="px-2 py-1 rounded-lg text-[10px] font-semibold bg-slate-900/70 text-white shadow-sm backdrop-blur-sm">
                                        📍 {{ $diag->plant_block_name }}
                                    </span>
                                @endif
                            </div>

                            <div class="absolute bottom-3 right-3">
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-900/80 text-white">
                                    Akurasi: {{ $diag->confidence_score }}%
                                </span>
                            </div>
                        </div>

                        <!-- Card Content -->
                        <div class="p-5">
                            <div class="text-[11px] text-slate-400 dark:text-slate-500 mb-1">
                                {{ $diag->created_at->format('d M Y, H:i') }} WIB
                            </div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-slate-100 leading-snug line-clamp-2" title="{{ $diag->detected_disease_name }}">
                                {{ $diag->detected_disease_name }}
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 line-clamp-2">
                                {{ $diag->ai_raw_recommendation['symptoms'] ?? 'Analisis visual daun.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Footer with Status Pill & Action -->
                    <div class="px-5 py-3.5 bg-slate-50 dark:bg-slate-900/60 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between">
                        @if($diag->recovery_status === 'sembuh')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950/70 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                <span>✓</span> Sembuh
                            </span>
                        @elseif($diag->recovery_status === 'dalam_perawatan')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 dark:bg-amber-950/70 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                                <span>⏳</span> Dalam Perawatan
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 dark:bg-rose-950/70 text-rose-800 dark:text-rose-300 border border-rose-200 dark:border-rose-800">
                                <span>⚠️</span> Sakit
                            </span>
                        @endif

                        <div class="flex items-center gap-3">
                            {{-- Tombol Hapus --}}
                            <form method="POST" action="{{ route('diagnoses.destroy', $diag) }}"
                                  x-data
                                  @submit.prevent="if(confirm('Hapus riwayat diagnosis \"{{ addslashes($diag->detected_disease_name) }}\"?\n\nFoto dan seluruh data akan dihapus permanen.')) $el.submit()">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        title="Hapus riwayat ini"
                                        class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 dark:hover:text-rose-400 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>

                            <a href="{{ route('diagnoses.show', $diag) }}" class="inline-flex items-center gap-1 text-xs font-bold text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300">
                                <span>Detail Solusi</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $diagnoses->links() }}
        </div>
    @endif
</div>
@endsection
