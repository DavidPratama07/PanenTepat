@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb -->
    <div>
        <a href="{{ route('encyclopedia.index') }}" class="text-xs font-bold text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 flex items-center gap-1 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Ensiklopedia Penyakit
        </a>
    </div>

    <!-- Disease Main Profile Card -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 border border-slate-100 dark:border-slate-700 shadow-sm transition">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-primary-50 dark:bg-primary-950/60 text-primary-700 dark:text-primary-300 border border-primary-100 dark:border-primary-800">
                    {{ $disease->vegetable->name }}
                </span>
                <span class="text-xs text-slate-400 dark:text-slate-500 italic">
                    {{ $disease->vegetable->scientific_name }}
                </span>
            </div>

            @php
                $pathogenColors = [
                    'jamur' => 'bg-purple-100 text-purple-800 border-purple-200 dark:bg-purple-950/70 dark:text-purple-300 dark:border-purple-800',
                    'bakteri' => 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-950/70 dark:text-blue-300 dark:border-blue-800',
                    'virus' => 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-950/70 dark:text-amber-300 dark:border-amber-800',
                    'hama' => 'bg-orange-100 text-orange-800 border-orange-200 dark:bg-orange-950/70 dark:text-orange-300 dark:border-orange-800',
                    'defisiensi_nutrisi' => 'bg-yellow-100 text-yellow-800 border-yellow-200 dark:bg-yellow-950/70 dark:text-yellow-300 dark:border-yellow-800',
                ];
            @endphp
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider border {{ $pathogenColors[$disease->pathogen_type] ?? 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300' }}">
                Patogen: {{ ucfirst($disease->pathogen_type) }}
            </span>
        </div>

        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-slate-100 leading-tight">
            {{ $disease->name }}
        </h2>
        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
            Panduan patologi dan proteksi tanaman hortikultura untuk budidaya intensif & urban farming.
        </p>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('diagnoses.create', ['vegetable_id' => $disease->vegetable_id]) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs shadow-md transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>Pindai Tanaman {{ $disease->vegetable->name }} dengan AI</span>
            </a>
            <a href="{{ route('forum.index', ['vegetable_id' => $disease->vegetable_id]) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 font-bold text-xs transition">
                <span>Diskusi di Forum &rarr;</span>
            </a>
        </div>
    </div>

    <!-- Treatment & Symptoms Detailed Sections -->
    <div class="space-y-6">
        <!-- 1. Symptoms -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 border border-slate-100 dark:border-slate-700 shadow-sm transition">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-2xl bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl">
                    🔍
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-slate-100">Gejala Visual & Morfologi Serangan</h3>
                    <p class="text-xs text-slate-400 dark:text-slate-500">Tanda-tanda kerusakan pada daun, batang, tajuk, atau buah</p>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-amber-50/40 dark:bg-amber-950/20 border border-amber-100/60 dark:border-amber-900/40 text-sm text-slate-700 dark:text-amber-100 leading-relaxed whitespace-pre-line">
                {{ $disease->symptoms }}
            </div>
        </div>

        <!-- 2. Organic Treatment -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 border border-slate-100 dark:border-slate-700 shadow-sm transition">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl">
                    🌿
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-slate-100">Penanganan Organik, Agens Hayati & Kultur Teknis</h3>
                    <p class="text-xs text-slate-400 dark:text-slate-500">Pengendalian ramah lingkungan, biopestisida, dan mikroba antagonis</p>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-emerald-50/40 dark:bg-emerald-950/20 border border-emerald-100/60 dark:border-emerald-900/40 text-sm text-slate-700 dark:text-emerald-100 leading-relaxed whitespace-pre-line">
                {{ $disease->organic_treatment }}
            </div>
        </div>

        <!-- 3. Chemical Treatment -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 border border-slate-100 dark:border-slate-700 shadow-sm transition">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-2xl bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xl">
                    🧪
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-slate-100">Penanganan Kimiawi Aman & Terarah</h3>
                    <p class="text-xs text-slate-400 dark:text-slate-500">Bahan aktif fungisida/bakterisida/insektisida legal dengan dosis anjuran</p>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-blue-50/40 dark:bg-blue-950/20 border border-blue-100/60 dark:border-blue-900/40 text-sm text-slate-700 dark:text-blue-100 leading-relaxed whitespace-pre-line">
                {{ $disease->chemical_treatment }}
            </div>
        </div>

        <!-- 4. Prevention -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 border border-slate-100 dark:border-slate-700 shadow-sm transition">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-2xl bg-purple-50 dark:bg-purple-950/50 text-purple-600 dark:text-purple-400 flex items-center justify-center text-xl">
                    🛡️
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-slate-100">Langkah Pencegahan & Manajemen Bedengan</h3>
                    <p class="text-xs text-slate-400 dark:text-slate-500">Sanitasi lahan, rotasi tanaman, dan perlindungan preventif</p>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-purple-50/40 dark:bg-purple-950/20 border border-purple-100/60 dark:border-purple-900/40 text-sm text-slate-700 dark:text-purple-100 leading-relaxed whitespace-pre-line">
                {{ $disease->prevention }}
            </div>
        </div>
    </div>

    <!-- Related Diseases in the Same Crop -->
    @if($relatedDiseases->isNotEmpty())
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 border border-slate-100 dark:border-slate-700 shadow-sm transition">
            <h3 class="text-base font-bold text-slate-900 dark:text-slate-100 mb-1">Penyakit Lain pada Tanaman {{ $disease->vegetable->name }}</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Waspadai juga potensi serangan penyakit berikut pada komoditas yang sama:</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach($relatedDiseases as $rel)
                    <a href="{{ route('encyclopedia.show', $rel) }}" class="p-4 rounded-2xl border border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 hover:bg-emerald-50/40 dark:hover:bg-slate-700/50 hover:border-primary-200 dark:hover:border-primary-700 transition flex items-center justify-between">
                        <div>
                            <div class="text-xs font-bold text-slate-800 dark:text-slate-200">{{ $rel->name }}</div>
                            <div class="text-[11px] text-slate-400 dark:text-slate-500 capitalize">Patogen: {{ $rel->pathogen_type }}</div>
                        </div>
                        <span class="text-primary-600 dark:text-primary-400 text-xs font-bold">&rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
