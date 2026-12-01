@extends('layouts.guest')

@section('content')
<div class="mb-6 text-center">
    <h1 class="text-xl font-bold text-slate-900 dark:text-white">Masuk ke Akun Anda</h1>
    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Pantau kesehatan tanaman dan atasi penyakit sayur lebih dini</p>
</div>

<!-- Quick Demo Accounts Button -->
<div class="mb-6 p-3.5 bg-slate-50 dark:bg-slate-700/50 border border-slate-200 dark:border-slate-700 rounded-2xl" x-data="{
    fill(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
}">
    <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">⚡ Masuk Cepat Akun Demo:</div>
    <div class="grid grid-cols-2 gap-2">
        <button type="button" @click="fill('petani@panentepat.test')" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-100 dark:bg-emerald-950/80 hover:bg-emerald-200 dark:hover:bg-emerald-900 text-emerald-800 dark:text-emerald-300 transition text-left flex items-center gap-1.5">
            <span>🌱</span>
            <span class="truncate">Petani Muda</span>
        </button>
        <button type="button" @click="fill('pakar@panentepat.test')" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-amber-100 dark:bg-amber-950/80 hover:bg-amber-200 dark:hover:bg-amber-900 text-amber-800 dark:text-amber-300 transition text-left flex items-center gap-1.5">
            <span>🔬</span>
            <span class="truncate">Pakar Tanaman</span>
        </button>
    </div>
</div>

<form method="POST" action="{{ route('auth.login.submit') }}" class="space-y-4">
    @csrf

    <div>
        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1">Alamat Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
            class="w-full px-4 py-2.5 rounded-xl border @error('email') border-rose-500 focus:ring-rose-500 @else border-slate-200 dark:border-slate-600 focus:ring-primary-500 @enderror bg-white dark:bg-slate-700 dark:text-white focus:border-transparent focus:outline-none focus:ring-2 text-sm text-slate-800 transition"
            placeholder="nama@panentepat.test">
        @error('email')
            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1">Kata Sandi</label>
        <input type="password" id="password" name="password" required
            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent focus:outline-none text-sm text-slate-800 transition"
            placeholder="••••••••">
    </div>

    <div class="flex items-center justify-between text-sm">
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="remember" class="w-4 h-4 rounded text-primary-600 focus:ring-primary-500 border-slate-300 dark:border-slate-600 dark:bg-slate-700">
            <span class="text-xs text-slate-600 dark:text-slate-300">Ingat Saya</span>
        </label>
    </div>

    <button type="submit"
        class="w-full py-3 px-4 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-sm shadow-lg shadow-primary-600/30 transition duration-200 flex items-center justify-center gap-2">
        <span>Masuk Sekarang</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
        </svg>
    </button>
</form>

<div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-700 text-center text-sm text-slate-500 dark:text-slate-400">
    Belum memiliki akun?
    <a href="{{ route('register') }}" class="font-bold text-primary-600 dark:text-emerald-400 hover:underline">
        Daftar Petani / Pakar
    </a>
</div>
@endsection
