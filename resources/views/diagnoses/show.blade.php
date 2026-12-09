@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6"
     x-data="{ showDeleteModal: false }">

    <!-- Delete Confirmation Modal -->
    <div x-show="showDeleteModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display: none;">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showDeleteModal = false"></div>
        <!-- Modal Box -->
        <div class="relative bg-white dark:bg-slate-800 rounded-3xl shadow-2xl w-full max-w-sm p-6 border border-slate-100 dark:border-slate-700"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            <div class="text-center">
                <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-rose-100 dark:bg-rose-950/60 flex items-center justify-center">
                    <svg class="w-7 h-7 text-rose-600 dark:text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <h3 class="text-base font-black text-slate-900 dark:text-white mb-1">Hapus Riwayat Diagnosis?</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">
                    Foto scan dan seluruh data diagnosis <strong class="text-slate-700 dark:text-slate-200">{{ $diagnosis->detected_disease_name }}</strong> akan dihapus secara permanen dan tidak dapat dipulihkan.
                </p>
                <div class="flex gap-3">
                    <button @click="showDeleteModal = false"
                            class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                        Batal
                    </button>
                    <form method="POST" action="{{ route('diagnoses.destroy', $diagnosis) }}" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm transition">
                            Ya, Hapus Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('diagnoses.index') }}" class="text-xs font-bold text-primary-600 dark:text-emerald-400 hover:underline flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Riwayat Diagnosa
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('forum.create', ['diagnosis_id' => $diagnosis->id, 'vegetable_id' => $diagnosis->vegetable_id]) }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 text-xs font-bold transition">
                <svg class="w-4 h-4 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                <span>Tanyakan di Forum</span>
            </a>

            {{-- Tombol Hapus --}}
            @if(Auth::id() === $diagnosis->user_id || Auth::user()->isAdmin())
                <button @click="showDeleteModal = true"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 dark:hover:bg-rose-950/70 text-rose-600 dark:text-rose-400 text-xs font-bold border border-rose-200 dark:border-rose-800 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    <span>Hapus</span>
                </button>
            @endif

            <a href="{{ route('diagnoses.create') }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-xs font-bold transition">
                <span>+ Scan Lagi</span>
            </a>
        </div>
    </div>

    <!-- Main Diagnosis Summary Card -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl overflow-hidden border border-slate-100 dark:border-slate-700/80 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-3">
            <!-- Left: Scanned Photo -->
            <div class="p-6 bg-slate-50/70 dark:bg-slate-900/60 border-b md:border-b-0 md:border-r border-slate-100 dark:border-slate-700 flex flex-col justify-between items-center text-center">
                <div class="w-full">
                    <div class="relative rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-600 shadow-sm bg-slate-900 group">
                        <img src="{{ asset('storage/' . $diagnosis->image_path) }}" 
                             alt="Foto Scan {{ $diagnosis->vegetable->name }}" 
                             class="w-full h-64 object-cover object-center"
                             onerror="this.src='https://placehold.co/400x400?text=Scan+Tanaman';">
                        <a href="{{ asset('storage/' . $diagnosis->image_path) }}" target="_blank" 
                           class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-bold">
                            Lihat Foto Asli ↗
                        </a>
                    </div>

                    <div class="mt-4 space-y-1">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-primary-50 dark:bg-emerald-950/60 text-primary-700 dark:text-emerald-300 border border-primary-100 dark:border-emerald-800">
                            {{ $diagnosis->vegetable->name }}
                        </span>
                        <p class="text-xs text-slate-500 dark:text-slate-300 italic">{{ $diagnosis->vegetable->scientific_name }}</p>
                        @if($diagnosis->plant_block_name)
                            <p class="text-xs font-semibold text-slate-600 dark:text-slate-300 mt-1">
                                📍 {{ $diagnosis->plant_block_name }}
                            </p>
                        @endif
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-200/60 dark:border-slate-700 w-full text-left text-xs text-slate-600 dark:text-slate-400 space-y-1">
                    <div>Waktu Scan: <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $diagnosis->created_at->format('d M Y, H:i') }} WIB</span></div>
                    <div>Pemilik: <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $diagnosis->user->name }}</span></div>
                </div>
            </div>

            <!-- Right: AI Diagnosis Results -->
            <div class="p-6 sm:p-8 md:col-span-2 flex flex-col justify-between space-y-6">
                <div>
                    <!-- Healthy or Diseased Tag -->
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        @if($diagnosis->is_healthy)
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                                Tanaman Terdiagnosis Sehat
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300 border border-rose-200 dark:border-rose-800">
                                <span class="w-2 h-2 rounded-full bg-rose-600 animate-pulse"></span>
                                Terdeteksi Gejala Penyakit / Hama
                            </span>
                        @endif

                        @php
                            $pathogen = $diagnosis->ai_raw_recommendation['pathogen_type'] ?? 'tidak_ada';
                            $pathogenColors = [
                                'jamur' => 'bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 border-purple-200 dark:border-purple-800',
                                'bakteri' => 'bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 border-blue-200 dark:border-blue-800',
                                'virus' => 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800',
                                'hama' => 'bg-orange-50 dark:bg-orange-950/60 text-orange-700 dark:text-orange-300 border-orange-200 dark:border-orange-800',
                                'defisiensi_nutrisi' => 'bg-yellow-50 dark:bg-yellow-950/60 text-yellow-700 dark:text-yellow-300 border-yellow-200 dark:border-yellow-800',
                                'tidak_ada' => 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-600',
                            ];
                        @endphp
                        @if($pathogen !== 'tidak_ada')
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold uppercase tracking-wider border {{ $pathogenColors[$pathogen] ?? 'bg-slate-100 text-slate-700' }}">
                                Patogen: {{ ucfirst($pathogen) }}
                            </span>
                        @endif
                    </div>

                    <!-- Disease Name -->
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white leading-tight">
                        {{ $diagnosis->detected_disease_name }}
                    </h3>

                    <!-- Confidence Gauge -->
                    <div class="mt-4 p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-700">
                        <div class="flex items-center justify-between text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">
                            <span>Tingkat Akurasi AI</span>
                            <span class="text-primary-600 dark:text-emerald-400 text-sm font-black">{{ $diagnosis->confidence_score }}%</span>
                        </div>
                        <div class="w-full bg-slate-200 dark:bg-slate-600 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-gradient-to-r from-emerald-500 to-primary-600 h-2.5 rounded-full transition-all duration-500" 
                                 style="width: {{ min(100, max(10, (float)$diagnosis->confidence_score)) }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- Recovery Status Current Badge -->
                <div class="p-4 rounded-2xl bg-slate-50/80 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-700 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Status Pemulihan Saat Ini</div>
                        <div class="text-base font-bold text-slate-800 dark:text-white capitalize mt-0.5">
                            @if($diagnosis->recovery_status === 'sembuh')
                                <span class="text-emerald-600 dark:text-emerald-400">✓ Sembuh / Tanaman Sehat</span>
                            @elseif($diagnosis->recovery_status === 'dalam_perawatan')
                                <span class="text-amber-600 dark:text-amber-400">⏳ Sedang Dalam Perawatan</span>
                            @else
                                <span class="text-rose-600 dark:text-rose-400">⚠️ Sakit (Perlu Penanganan)</span>
                            @endif
                        </div>
                    </div>
                    @if($diagnosis->disease_id)
                        <a href="{{ route('encyclopedia.show', $diagnosis->disease_id) }}" class="text-xs font-bold text-primary-600 dark:text-emerald-400 hover:underline">
                            Ensiklopedia Lengkap &rarr;
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Detailed Diagnostic Recommendations -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- 1. Gejala Visual -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700/80 shadow-sm flex flex-col">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-2xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center text-lg">
                    🔍
                </div>
                <div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Gejala Visual yang Teramati</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Tanda fisik pada daun, batang, atau buah</p>
                </div>
            </div>
            <div class="text-[15px] text-slate-800 dark:text-slate-200 leading-relaxed bg-amber-50/40 dark:bg-amber-950/20 p-4 rounded-2xl border border-amber-100/60 dark:border-amber-900/40 flex-1">
                {{ $diagnosis->ai_raw_recommendation['symptoms'] ?? 'Tidak ada data gejala.' }}
            </div>
        </div>

        <!-- 2. Solusi Organik -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700/80 shadow-sm flex flex-col">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-lg">
                    🌿
                </div>
                <div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Penanganan Organik & Nabati</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Solusi ramah lingkungan & bioprotektan</p>
                </div>
            </div>
            <div class="text-[15px] text-slate-800 dark:text-slate-200 leading-relaxed bg-emerald-50/40 dark:bg-emerald-950/20 p-4 rounded-2xl border border-emerald-100/60 dark:border-emerald-900/40 flex-1">
                {{ $diagnosis->ai_raw_recommendation['organic_treatment'] ?? 'Tidak ada data pengobatan organik.' }}
            </div>
        </div>

        <!-- 3. Solusi Kimiawi Aman -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700/80 shadow-sm flex flex-col">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-2xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center text-lg">
                    🧪
                </div>
                <div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Penanganan Kimiawi Terarah</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Pestisida/fungisida anjuran & dosis tepat</p>
                </div>
            </div>
            <div class="text-[15px] text-slate-800 dark:text-slate-200 leading-relaxed bg-blue-50/40 dark:bg-blue-950/20 p-4 rounded-2xl border border-blue-100/60 dark:border-blue-900/40 flex-1">
                {{ $diagnosis->ai_raw_recommendation['chemical_treatment'] ?? 'Tidak ada anjuran kimia.' }}
            </div>
        </div>

        <!-- 4. Tindakan Pencegahan -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700/80 shadow-sm flex flex-col">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-2xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 flex items-center justify-center text-lg">
                    🛡️
                </div>
                <div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Langkah Pencegahan & Sanitasi</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Perawatan lahan jangka panjang</p>
                </div>
            </div>
            <div class="text-[15px] text-slate-800 dark:text-slate-200 leading-relaxed bg-purple-50/40 dark:bg-purple-950/20 p-4 rounded-2xl border border-purple-100/60 dark:border-purple-900/40 flex-1">
                {{ $diagnosis->ai_raw_recommendation['prevention'] ?? 'Tidak ada anjuran pencegahan.' }}
            </div>
        </div>
    </div>

    <!-- Update Recovery Status & Farmer Notes Form -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 border border-slate-100 dark:border-slate-700/80 shadow-sm">
        <h4 class="text-base font-bold text-slate-900 dark:text-white mb-1">Perbarui Status Pemulihan & Catatan Lahan</h4>
        <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">
            Catat perkembangan tindakan penyemprotan, pemupukan ulang, atau perubahan kondisi tanaman di blok ini.
        </p>

        <form method="POST" action="{{ route('diagnoses.update', $diagnosis) }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                    Status Pemulihan Tanaman
                </label>
                <div class="grid grid-cols-3 gap-3" x-data="{ currentStatus: '{{ old('recovery_status', $diagnosis->recovery_status) }}' }">
                    <label :class="currentStatus === 'sakit' ? 'border-rose-500 bg-rose-50/50 dark:bg-rose-950/40 ring-2 ring-rose-500/20' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50'"
                           class="border rounded-2xl p-3 text-center cursor-pointer transition">
                        <input type="radio" name="recovery_status" value="sakit" class="sr-only" x-model="currentStatus">
                        <span class="block text-lg mb-0.5">⚠️</span>
                        <span class="text-xs font-bold text-rose-700 dark:text-rose-400">Sakit</span>
                    </label>

                    <label :class="currentStatus === 'dalam_perawatan' ? 'border-amber-500 bg-amber-50/50 dark:bg-amber-950/40 ring-2 ring-amber-500/20' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50'"
                           class="border rounded-2xl p-3 text-center cursor-pointer transition">
                        <input type="radio" name="recovery_status" value="dalam_perawatan" class="sr-only" x-model="currentStatus">
                        <span class="block text-lg mb-0.5">⏳</span>
                        <span class="text-xs font-bold text-amber-700 dark:text-amber-400">Dalam Perawatan</span>
                    </label>

                    <label :class="currentStatus === 'sembuh' ? 'border-emerald-500 bg-emerald-50/50 dark:bg-emerald-950/40 ring-2 ring-emerald-500/20' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50'"
                           class="border rounded-2xl p-3 text-center cursor-pointer transition">
                        <input type="radio" name="recovery_status" value="sembuh" class="sr-only" x-model="currentStatus">
                        <span class="block text-lg mb-0.5">🌱</span>
                        <span class="text-xs font-bold text-emerald-700 dark:text-emerald-400">Sembuh / Normal</span>
                    </label>
                </div>
            </div>

            <div>
                <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
                    Catatan Tindakan Petani
                </label>
                <textarea id="notes" name="notes" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm text-slate-800"
                          placeholder="Contoh: Sudah disemprot fungisida nabati mimba dosis 5 ml/liter pada 14 November sore. Gejala bercak mulai mengering.">{{ old('notes', $diagnosis->notes) }}</textarea>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs shadow-md transition">
                    Simpan Perubahan Catatan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
