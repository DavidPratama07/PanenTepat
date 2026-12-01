@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb -->
    <div>
        <a href="{{ route('forum.index') }}" class="text-xs font-bold text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 flex items-center gap-1 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Linimasa Forum
        </a>
        <h2 class="text-2xl font-extrabold text-slate-900 dark:text-slate-100 tracking-tight">Mulai Topik Diskusi Tani Baru</h2>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
            Bagikan pertanyaan, kendala lapangan, atau minta pendapat pakar tanaman tentang hasil diagnosa Anda.
        </p>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 border border-slate-100 dark:border-slate-700 shadow-sm transition">
        <form method="POST" action="{{ route('forum.store') }}" class="space-y-6">
            @csrf

            <!-- 1. Komoditas Sayuran -->
            <div>
                <label for="vegetable_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
                    Komoditas Sayuran Terkait <span class="text-rose-500">*</span>
                </label>
                <select name="vegetable_id" id="vegetable_id" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-sm font-semibold text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-primary-500 focus:outline-none">
                    <option value="">Pilih Komoditas Sayuran...</option>
                    @foreach($vegetables as $crop)
                        <option value="{{ $crop->id }}" {{ old('vegetable_id', request('vegetable_id')) == $crop->id ? 'selected' : '' }}>
                            {{ $crop->name }} ({{ $crop->scientific_name }})
                        </option>
                    @endforeach
                </select>
                @error('vegetable_id')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- 2. Lampirkan Hasil Scan Diagnosa (Opsional) -->
            <div>
                <label for="diagnosis_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
                    Lampirkan Hasil Pindaian AI <span class="text-slate-400 dark:text-slate-500 font-normal lowercase">(opsional)</span>
                </label>
                <select name="diagnosis_id" id="diagnosis_id"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-sm text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-primary-500 focus:outline-none">
                    <option value="">-- Tanpa Lampiran Scan --</option>
                    @foreach($userDiagnoses as $diag)
                        <option value="{{ $diag->id }}" {{ old('diagnosis_id', $selectedDiagnosisId) == $diag->id ? 'selected' : '' }}>
                            [{{ $diag->created_at->format('d/m/Y') }}] {{ $diag->vegetable->name }} - {{ $diag->detected_disease_name }} ({{ $diag->confidence_score }}%)
                            {{ $diag->plant_block_name ? ' [Blok: ' . $diag->plant_block_name . ']' : '' }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-[11px] text-slate-400 dark:text-slate-500">Pakar dapat langsung meninjau foto dan rekomendasi AI yang Anda lampirkan.</p>
                @error('diagnosis_id')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- 3. Judul Diskusi -->
            <div>
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
                    Judul Topik Diskusi <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500"
                       placeholder="Contoh: Daun cabai merah menguning dan layu di siang hari terik">
                @error('title')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- 4. Isi Uraian Kendala -->
            <div>
                <label for="content" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
                    Uraian Pertanyaan & Kondisi Lahan <span class="text-rose-500">*</span>
                </label>
                <textarea id="content" name="content" rows="6" required
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500"
                          placeholder="Jelaskan secara rinci: usia tanaman, jenis media tanam/pupuk yang sudah digunakan, cuaca belakangan ini, dan tindakan apa yang sudah dicoba...">{{ old('content') }}</textarea>
                @error('content')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 dark:border-slate-700 flex items-center justify-end gap-3">
                <a href="{{ route('forum.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs shadow-md transition">
                    Terbitkan Diskusi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
