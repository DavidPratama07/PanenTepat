@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="max-w-2xl">
        <h2 class="text-2xl font-extrabold text-slate-900 dark:text-slate-100 tracking-tight">Ensiklopedia Penyakit & Hama Hortikultura</h2>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
            Katalog terlengkap gejala patogen, pengendalian hayati/organik, dan perlakuan kimiawi tepat sasaran untuk 5 sayuran utama.
        </p>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm space-y-4 transition">
        <form method="GET" action="{{ route('encyclopedia.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <!-- Keyword Search -->
            <div class="sm:col-span-6">
                <label for="q" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Cari Penyakit / Gejala</label>
                <div class="relative">
                    <input type="text" id="q" name="q" value="{{ request('q') }}"
                           class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-primary-500 focus:outline-none"
                           placeholder="Ketik kata kunci: patek, fusarium, busuk daun, bercak...">
                    <svg class="w-4 h-4 text-slate-400 dark:text-slate-500 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Vegetable Filter -->
            <div class="sm:col-span-3">
                <label for="vegetable_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Komoditas</label>
                <select name="vegetable_id" id="vegetable_id" onchange="this.form.submit()"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-primary-500 focus:outline-none">
                    <option value="">Semua Komoditas (5)</option>
                    @foreach($vegetables as $crop)
                        <option value="{{ $crop->id }}" {{ request('vegetable_id') == $crop->id ? 'selected' : '' }}>
                            {{ $crop->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Pathogen Filter -->
            <div class="sm:col-span-3">
                <label for="pathogen_type" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Jenis Patogen</label>
                <select name="pathogen_type" id="pathogen_type" onchange="this.form.submit()"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-primary-500 focus:outline-none">
                    <option value="">Semua Patogen</option>
                    <option value="jamur" {{ request('pathogen_type') == 'jamur' ? 'selected' : '' }}>🍄 Jamur / Cendawan</option>
                    <option value="bakteri" {{ request('pathogen_type') == 'bakteri' ? 'selected' : '' }}>🦠 Bakteri</option>
                    <option value="virus" {{ request('pathogen_type') == 'virus' ? 'selected' : '' }}>🧬 Virus</option>
                    <option value="hama" {{ request('pathogen_type') == 'hama' ? 'selected' : '' }}>🐛 Hama Serangga</option>
                    <option value="defisiensi_nutrisi" {{ request('pathogen_type') == 'defisiensi_nutrisi' ? 'selected' : '' }}>🍂 Defisiensi Nutrisi</option>
                </select>
            </div>
        </form>

        <!-- Quick Crop Pill Buttons -->
        <div class="flex flex-wrap gap-2 pt-2 border-t border-slate-100 dark:border-slate-700">
            <a href="{{ route('encyclopedia.index') }}" 
               class="px-3 py-1 rounded-xl text-xs font-bold transition {{ !request('vegetable_id') ? 'bg-primary-600 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-600' }}">
                Semua Sayuran
            </a>
            @foreach($vegetables as $crop)
                <a href="{{ route('encyclopedia.index', ['vegetable_id' => $crop->id]) }}" 
                   class="px-3 py-1 rounded-xl text-xs font-bold transition {{ request('vegetable_id') == $crop->id ? 'bg-primary-600 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-600' }}">
                    {{ $crop->name }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Disease Cards Grid -->
    @if($diseases->isEmpty())
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-12 text-center border border-slate-100 dark:border-slate-700 shadow-sm">
            <div class="text-4xl mb-3">📖</div>
            <h4 class="text-base font-bold text-slate-800 dark:text-slate-100">Penyakit Tidak Ditemukan</h4>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 max-w-sm mx-auto">
                Coba gunakan kata kunci pencarian yang lain atau reset filter komoditas sayuran.
            </p>
            <div class="mt-4">
                <a href="{{ route('encyclopedia.index') }}" class="px-4 py-2 rounded-xl bg-primary-600 text-xs font-bold text-white hover:bg-primary-700">
                    Reset Filter Pencarian
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $pathogenColors = [
                    'jamur' => 'bg-purple-100 text-purple-800 border-purple-200 dark:bg-purple-950/70 dark:text-purple-300 dark:border-purple-800',
                    'bakteri' => 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-950/70 dark:text-blue-300 dark:border-blue-800',
                    'virus' => 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-950/70 dark:text-amber-300 dark:border-amber-800',
                    'hama' => 'bg-orange-100 text-orange-800 border-orange-200 dark:bg-orange-950/70 dark:text-orange-300 dark:border-orange-800',
                    'defisiensi_nutrisi' => 'bg-yellow-100 text-yellow-800 border-yellow-200 dark:bg-yellow-950/70 dark:text-yellow-300 dark:border-yellow-800',
                ];
            @endphp
            @foreach($diseases as $disease)
                <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <!-- Crop & Pathogen Badges -->
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-primary-50 dark:bg-primary-950/60 text-primary-700 dark:text-primary-300 border border-primary-100 dark:border-primary-800">
                                {{ $disease->vegetable->name }}
                            </span>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider border {{ $pathogenColors[$disease->pathogen_type] ?? 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300' }}">
                                {{ ucfirst($disease->pathogen_type) }}
                            </span>
                        </div>

                        <!-- Disease Name -->
                        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 mb-2">
                            {{ $disease->name }}
                        </h3>

                        <!-- Symptoms Snippet -->
                        <div class="text-xs text-slate-600 dark:text-slate-400 mb-4 line-clamp-3 leading-relaxed">
                            <strong class="text-slate-800 dark:text-slate-200 font-semibold">Gejala:</strong> {{ $disease->symptoms }}
                        </div>

                        <!-- Treatments Preview -->
                        <div class="space-y-2 text-xs bg-slate-50 dark:bg-slate-900/60 p-3 rounded-2xl border border-slate-100 dark:border-slate-700">
                            <div class="line-clamp-2">
                                <span class="text-emerald-700 dark:text-emerald-400 font-bold">🌿 Organik:</span>
                                <span class="text-slate-600 dark:text-slate-400">{{ $disease->organic_treatment }}</span>
                            </div>
                            <div class="line-clamp-2">
                                <span class="text-blue-700 dark:text-blue-400 font-bold">🧪 Kimiawi:</span>
                                <span class="text-slate-600 dark:text-slate-400">{{ $disease->chemical_treatment }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Action -->
                    <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between">
                        <a href="{{ route('diagnoses.create', ['vegetable_id' => $disease->vegetable_id]) }}" class="text-[11px] font-bold text-slate-400 dark:text-slate-500 hover:text-primary-600 dark:hover:text-primary-400">
                            + Pindai {{ $disease->vegetable->name }}
                        </a>
                        <a href="{{ route('encyclopedia.show', $disease) }}" class="inline-flex items-center gap-1 text-xs font-bold text-primary-600 dark:text-primary-400 hover:text-primary-800 dark:hover:text-primary-300">
                            <span>Baca Panduan Lengkap</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $diseases->links() }}
        </div>
    @endif
</div>
@endsection
