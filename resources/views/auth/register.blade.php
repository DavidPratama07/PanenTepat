@extends('layouts.guest')

@section('content')
<div class="mb-6 text-center">
    <h1 class="text-xl font-bold text-slate-900 dark:text-white">Bergabung dengan PanenTepat</h1>
    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Platform monitoring tanaman sayur berbasis kecerdasan buatan</p>
</div>

<form method="POST" action="{{ route('auth.register.submit') }}" class="space-y-4">
    @csrf

    <div>
        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1">Nama Lengkap</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
            class="w-full px-4 py-2.5 rounded-xl border @error('name') border-rose-500 focus:ring-rose-500 @else border-slate-200 dark:border-slate-600 focus:ring-primary-500 @enderror bg-white dark:bg-slate-700 dark:text-white focus:border-transparent focus:outline-none focus:ring-2 text-sm text-slate-800 transition"
            placeholder="Contoh: Budi Santoso">
        @error('name')
            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1">Alamat Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required
            class="w-full px-4 py-2.5 rounded-xl border @error('email') border-rose-500 focus:ring-rose-500 @else border-slate-200 dark:border-slate-600 focus:ring-primary-500 @enderror bg-white dark:bg-slate-700 dark:text-white focus:border-transparent focus:outline-none focus:ring-2 text-sm text-slate-800 transition"
            placeholder="nama@email.com">
        @error('email')
            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Peran Pengguna</label>
        <div class="grid grid-cols-2 gap-3" x-data="{ selectedRole: '{{ old('role', 'petani') }}' }">
            <label :class="selectedRole === 'petani' ? 'border-primary-500 bg-emerald-50/50 dark:bg-emerald-950/40 ring-2 ring-primary-500/20' : 'border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700'"
                class="relative border rounded-2xl p-3 flex flex-col items-center text-center cursor-pointer transition hover:border-primary-400">
                <input type="radio" name="role" value="petani" class="sr-only" x-model="selectedRole">
                <span class="text-2xl mb-1">🌱</span>
                <span class="text-xs font-bold text-slate-800 dark:text-white">Petani Muda</span>
                <span class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">Praktisi Urban / Kebun</span>
            </label>

            <label :class="selectedRole === 'pakar' ? 'border-amber-500 bg-amber-50/50 dark:bg-amber-950/40 ring-2 ring-amber-500/20' : 'border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700'"
                class="relative border rounded-2xl p-3 flex flex-col items-center text-center cursor-pointer transition hover:border-amber-400">
                <input type="radio" name="role" value="pakar" class="sr-only" x-model="selectedRole">
                <span class="text-2xl mb-1">🔬</span>
                <span class="text-xs font-bold text-slate-800 dark:text-white">Pakar Tanaman</span>
                <span class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">Agronomis / Konsultan</span>
            </label>
        </div>
        @error('role')
            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1">Kata Sandi</label>
            <input type="password" id="password" name="password" required
                class="w-full px-4 py-2.5 rounded-xl border @error('password') border-rose-500 @else border-slate-200 dark:border-slate-600 @enderror bg-white dark:bg-slate-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent focus:outline-none text-sm text-slate-800 transition"
                placeholder="Min. 8 karakter">
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1">Ulangi Sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent focus:outline-none text-sm text-slate-800 transition"
                placeholder="Ketik ulang">
        </div>
    </div>
    @error('password')
        <p class="text-xs text-rose-600 dark:text-rose-400 font-medium">{{ $message }}</p>
    @enderror

    <button type="submit"
        class="w-full mt-2 py-3 px-4 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-sm shadow-lg shadow-primary-600/30 transition duration-200 flex items-center justify-center gap-2">
        <span>Daftar Akun Baru</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
        </svg>
    </button>
</form>

<div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-700 text-center text-sm text-slate-500 dark:text-slate-400">
    Sudah memiliki akun?
    <a href="{{ route('login') }}" class="font-bold text-primary-600 dark:text-emerald-400 hover:underline">
        Masuk di sini
    </a>
</div>
@endsection
