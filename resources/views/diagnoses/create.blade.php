@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Title -->
    <div>
        <a href="{{ route('diagnoses.index') }}" class="text-xs font-bold text-primary-600 dark:text-emerald-400 hover:underline flex items-center gap-1 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Riwayat Diagnosa
        </a>
        <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">Pindai & Diagnosis Tanaman AI</h2>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
            Unggah foto daun atau bagian tanaman sayur Anda. AI Terpadu akan mendeteksi gejala visual dan menyusun rekomendasi penanganan terpadu.
        </p>
    </div>

    <!-- Form Container -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 border border-slate-100 dark:border-slate-700/80 shadow-sm" 
         x-data="{
             selectedVegetable: '{{ old('vegetable_id', request('vegetable_id', $vegetables->first()->id ?? '')) }}',
             imagePreview: null,
             fileName: '',
             isSubmitting: false,
             fileChosen(event) {
                 const file = event.target.files[0];
                 if (!file) return;
                 this.fileName = file.name;
                 const reader = new FileReader();
                 reader.onload = (e) => { this.imagePreview = e.target.result; };
                 reader.readAsDataURL(file);
             }
         }">

        <form method="POST" action="{{ route('diagnoses.store') }}" enctype="multipart/form-data" @submit="isSubmitting = true" class="space-y-6">
            @csrf

            <!-- 1. Pilih Komoditas Sayuran -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                    1. Pilih Komoditas Sayuran <span class="text-rose-500">*</span>
                </label>
                
                @php
                    $cropEmojis = [
                        'Cabai Merah' => '🌶️',
                        'Tomat' => '🍅',
                        'Sawi Pakcoy' => '🥬',
                        'Kangkung' => '🌿',
                        'Terong' => '🍆',
                    ];
                @endphp

                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                    @foreach($vegetables as $crop)
                        <label :class="selectedVegetable == '{{ $crop->id }}' ? 'border-primary-600 dark:border-emerald-500 bg-emerald-50/60 dark:bg-emerald-950/40 ring-2 ring-primary-500/20' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 bg-white dark:bg-slate-900/50'"
                               class="border rounded-2xl p-3 flex flex-col items-center text-center cursor-pointer transition">
                            <input type="radio" name="vegetable_id" value="{{ $crop->id }}" class="sr-only" x-model="selectedVegetable">
                            <span class="text-3xl mb-1">{{ $cropEmojis[$crop->name] ?? '🌱' }}</span>
                            <span class="text-xs font-bold text-slate-800 dark:text-white leading-tight">{{ $crop->name }}</span>
                            <span class="text-[10px] text-slate-400 italic mt-0.5">{{ $crop->scientific_name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('vegetable_id')
                    <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- 2. Blok / Bedengan Lahan (Opsional) -->
            <div>
                <label for="plant_block_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
                    2. Identitas Blok / Bedeng Tanaman <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                </label>
                <input type="text" id="plant_block_name" name="plant_block_name" value="{{ old('plant_block_name') }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm text-slate-800"
                       placeholder="Contoh: Bedengan A-03, Hidroponik Rak 2, GreenHouse Barat">
                <p class="mt-1 text-[11px] text-slate-400">Membantu Anda melacak lokasi tanaman yang sakit saat pemulihan.</p>
                @error('plant_block_name')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- 3. Unggah Foto Daun / Tanaman -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                    3. Unggah Foto Gejala Tanaman <span class="text-rose-500">*</span>
                </label>

                <!-- Dropzone Area -->
                <div class="relative border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-3xl p-6 text-center hover:border-primary-500 dark:hover:border-emerald-400 transition bg-slate-50/50 dark:bg-slate-700/30">
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" required
                           @change="fileChosen($event)"
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                    <!-- Preview Mode -->
                    <template x-if="imagePreview">
                        <div class="space-y-3">
                            <div class="relative inline-block max-w-sm rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-600 shadow-md">
                                <img :src="imagePreview" alt="Pratinjau Tanaman" class="max-h-72 w-auto object-contain mx-auto">
                            </div>
                            <p class="text-xs font-bold text-primary-700 dark:text-emerald-300" x-text="fileName"></p>
                            <span class="inline-block text-[11px] text-slate-500 dark:text-slate-300 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 px-3 py-1 rounded-full">
                                Klik atau geser foto baru untuk mengganti
                            </span>
                        </div>
                    </template>

                    <!-- Initial Placeholder Mode -->
                    <template x-if="!imagePreview">
                        <div class="py-6 space-y-3">
                            <div class="w-14 h-14 mx-auto rounded-2xl bg-primary-50 dark:bg-emerald-950/60 text-primary-600 dark:text-emerald-400 flex items-center justify-center text-2xl shadow-inner">
                                📷
                            </div>
                            <div>
                                <span class="text-sm font-bold text-primary-700 dark:text-emerald-400 hover:underline">Klik untuk memilih foto</span>
                                <span class="text-sm text-slate-500 dark:text-slate-400"> atau seret gambar ke sini</span>
                            </div>
                            <p class="text-xs text-slate-400">
                                Format: JPG, PNG, atau WEBP (Maksimal 5 MB)
                            </p>
                            <div class="pt-2 flex justify-center gap-4 text-[11px] text-slate-400">
                                <span>✓ Fokus tajam pada daun</span>
                                <span>✓ Pencahayaan cukup</span>
                                <span>✓ Satu objek utama</span>
                            </div>
                        </div>
                    </template>
                </div>
                @error('image')
                    <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button with Loading State -->
            <div class="pt-4 border-t border-slate-100 dark:border-slate-700">
                <button type="submit" 
                        :disabled="isSubmitting"
                        :class="isSubmitting ? 'bg-slate-400 cursor-not-allowed' : 'bg-primary-600 hover:bg-primary-700 active:scale-98'"
                        class="w-full py-4 px-6 rounded-2xl text-white font-bold text-sm shadow-xl shadow-primary-600/25 transition duration-200 flex items-center justify-center gap-3">
                    
                    <!-- Loading Spinner -->
                    <svg x-show="isSubmitting" x-cloak class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>

                    <span x-show="!isSubmitting">Mulai Analisis Tanaman</span>
                    <span x-show="isSubmitting" x-cloak>Sedang Menganalisis dengan Model AI... Mohon tunggu 5-15 detik</span>
                </button>
                <p class="text-center text-[11px] text-slate-400 mt-2">
                    Foto dianalisis secara aman melalui integrasi mesin AI pintar PanenTepat.
                </p>
            </div>
        </form>
    </div>
</div>
@endsection
