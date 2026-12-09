<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'PanenTepat' }} - Platform Kesehatan Tanaman Hortikultura</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}?v=2">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Theme Initialization Script (Avoid Flash) -->
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#1E824C',
                            50: '#E8F5E9',
                            100: '#C8E6C9',
                            200: '#A5D6A7',
                            300: '#81C784',
                            400: '#4ADE80',
                            500: '#1E824C',
                            600: '#196F3D',
                            700: '#145A32',
                            800: '#0F4526',
                            900: '#0B331A',
                            950: '#051E0E',
                        },
                        accent: {
                            DEFAULT: '#F39C12',
                            50: '#FEF9E7',
                            100: '#FCF3CF',
                            500: '#F39C12',
                            600: '#D68910',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        [x-cloak] { display: none !important; }
        /* Mode Siang Anti-Silau (Soft Sage Tint) */
        html:not(.dark) .bg-white {
            background-color: #f4f7f5 !important;
        }
        html:not(.dark) .bg-slate-50 {
            background-color: #e9efe9 !important;
        }
        html:not(.dark) input:not([type="checkbox"]):not([type="radio"]),
        html:not(.dark) textarea,
        html:not(.dark) select {
            background-color: #f8fbf9 !important;
        }
    </style>
</head>
<body class="bg-[#e3ebe5] dark:bg-slate-900 min-h-screen text-slate-800 dark:text-slate-100 antialiased flex flex-col md:flex-row transition-colors duration-200"
      x-data="{ 
          mobileMenuOpen: false,
          darkMode: document.documentElement.classList.contains('dark'),
          toggleTheme() {
              this.darkMode = !this.darkMode;
              if (this.darkMode) {
                  document.documentElement.classList.add('dark');
                  localStorage.setItem('theme', 'dark');
              } else {
                  document.documentElement.classList.remove('dark');
                  localStorage.setItem('theme', 'light');
              }
          }
      }">

    <!-- Mobile Drawer Backdrop -->
    <div x-show="mobileMenuOpen" 
         x-cloak
         @click="mobileMenuOpen = false" 
         class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm md:hidden transition-opacity">
    </div>

    <!-- Sidebar Navigation -->
    <aside :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
           class="fixed inset-y-0 left-0 z-50 w-72 bg-white dark:bg-slate-800 border-r border-slate-200 dark:border-slate-700/80 flex flex-col transition-transform duration-300 ease-in-out md:static md:h-screen md:sticky md:top-0">
        
        <!-- App Logo & Branding -->
        <div class="h-20 flex items-center justify-between px-6 border-b border-slate-100 dark:border-slate-700/80">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="PanenTepat" class="w-10 h-10 rounded-xl object-contain shadow-sm flex-shrink-0">
                <div>
                    <span class="text-xl font-black text-slate-900 dark:text-white tracking-tight block">Panen<span class="text-primary-600 dark:text-emerald-400">Tepat</span></span>
                    <span class="text-[10px] font-bold text-slate-400 dark:text-slate-400 tracking-widest uppercase block">Smart Agri Health</span>
                </div>
            </a>

            <!-- Close button on mobile -->
            <button @click="mobileMenuOpen = false" class="md:hidden text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Quick Scan Action Button -->
        <div class="p-4">
            <a href="{{ route('diagnoses.create') }}" 
               class="w-full py-3 px-4 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-sm shadow-lg shadow-primary-600/25 flex items-center justify-center gap-2 transition transform active:scale-95">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>Pindai Tanaman AI</span>
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 space-y-1 overflow-y-auto">
            <div class="px-3 pt-2 pb-1 text-[11px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-400">Menu Utama</div>

            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('dashboard') || request()->routeIs('home') ? 'bg-primary-50 dark:bg-primary-950/40 text-primary-700 dark:text-emerald-400 font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('dashboard') || request()->routeIs('home') ? 'text-primary-600 dark:text-emerald-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span>Dasbor Lahan</span>
            </a>

            <!-- Diagnoses History -->
            <a href="{{ route('diagnoses.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('diagnoses.index') || request()->routeIs('diagnoses.show') ? 'bg-primary-50 dark:bg-primary-950/40 text-primary-700 dark:text-emerald-400 font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('diagnoses.index') || request()->routeIs('diagnoses.show') ? 'text-primary-600 dark:text-emerald-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                <span>Riwayat Diagnosa</span>
            </a>

            <!-- Encyclopedia -->
            <a href="{{ route('encyclopedia.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('encyclopedia.*') ? 'bg-primary-50 dark:bg-primary-950/40 text-primary-700 dark:text-emerald-400 font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('encyclopedia.*') ? 'text-primary-600 dark:text-emerald-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <span>Ensiklopedia Hama</span>
            </a>

            <!-- Forum Diskusi -->
            <a href="{{ route('forum.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('forum.*') ? 'bg-primary-50 dark:bg-primary-950/40 text-primary-700 dark:text-emerald-400 font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('forum.*') ? 'text-primary-600 dark:text-emerald-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path>
                </svg>
                <span>Forum Komunitas Tani</span>
            </a>

            <!-- Sahabat Tani (Chat AI) -->
            <a href="{{ route('chat.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('chat.*') ? 'bg-primary-50 dark:bg-primary-950/40 text-primary-700 dark:text-emerald-400 font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('chat.*') ? 'text-primary-600 dark:text-emerald-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                </svg>
                <span>Sahabat Tani</span>
            </a>

            <div class="pt-6 px-3 pb-1 text-[11px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-400">Komoditas Didukung (5)</div>
            <div class="px-3 py-2 space-y-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                <div class="flex items-center justify-between">
                    <span class="flex items-center gap-2">🌶️ Cabai Merah</span>
                    <span class="text-[10px] bg-slate-100 dark:bg-slate-700 px-1.5 py-0.5 rounded text-slate-600 dark:text-slate-300">80 hr</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="flex items-center gap-2">🍅 Tomat</span>
                    <span class="text-[10px] bg-slate-100 dark:bg-slate-700 px-1.5 py-0.5 rounded text-slate-600 dark:text-slate-300">65 hr</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="flex items-center gap-2">🥬 Sawi Pakcoy</span>
                    <span class="text-[10px] bg-slate-100 dark:bg-slate-700 px-1.5 py-0.5 rounded text-slate-600 dark:text-slate-300">35 hr</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="flex items-center gap-2">🌿 Kangkung</span>
                    <span class="text-[10px] bg-slate-100 dark:bg-slate-700 px-1.5 py-0.5 rounded text-slate-600 dark:text-slate-300">25 hr</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="flex items-center gap-2">🍆 Terong</span>
                    <span class="text-[10px] bg-slate-100 dark:bg-slate-700 px-1.5 py-0.5 rounded text-slate-600 dark:text-slate-300">75 hr</span>
                </div>
            </div>
        </nav>

        <!-- User Profile Footer -->
        <div class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-800/80">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="w-9 h-9 rounded-full bg-primary-100 dark:bg-emerald-950 text-primary-700 dark:text-emerald-300 font-bold flex items-center justify-center flex-shrink-0 text-sm">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <div class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ Auth::user()->name }}</div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <!-- Logout Form -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar" class="p-2 text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-950/40 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar Header -->
        <header class="h-20 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700/80 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-30 transition-colors duration-200">
            <div class="flex items-center gap-4">
                <button @click="mobileMenuOpen = true" class="md:hidden p-2 rounded-lg text-slate-500 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <h1 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white truncate">
                    {{ $header ?? 'PanenTepat' }}
                </h1>
            </div>

            <!-- Role Badge, Dark Mode Toggle & Quick Scan -->
            <div class="flex items-center gap-2.5 sm:gap-3">
                <!-- Dark Mode Toggle Button -->
                <button @click="toggleTheme()" type="button" 
                        class="p-2 sm:px-3 sm:py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700/60 text-slate-600 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition flex items-center gap-1.5 text-xs font-semibold"
                        :title="darkMode ? 'Beralih ke Mode Siang / Terang' : 'Beralih ke Mode Malam / Gelap'">
                    <!-- Sun icon when dark -->
                    <template x-if="darkMode">
                        <div class="flex items-center gap-1.5 text-amber-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span class="hidden sm:inline">Siang</span>
                        </div>
                    </template>
                    <!-- Moon icon when light -->
                    <template x-if="!darkMode">
                        <div class="flex items-center gap-1.5 text-slate-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                            </svg>
                            <span class="hidden sm:inline">Malam</span>
                        </div>
                    </template>
                </button>

                @if (Auth::user()->isPakar())
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-800 shadow-sm">
                        <span>🔬</span>
                        <span class="hidden sm:inline">Pakar Tanaman</span>
                    </span>
                @elseif (Auth::user()->isAdmin())
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-purple-100 dark:bg-purple-950/60 text-purple-800 dark:text-purple-300 border border-purple-200 dark:border-purple-800 shadow-sm">
                        <span>🛡️</span>
                        <span class="hidden sm:inline">Admin</span>
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 shadow-sm">
                        <span>🌱</span>
                        <span class="hidden sm:inline">Petani Muda</span>
                    </span>
                @endif

                <a href="{{ route('diagnoses.create') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-xs font-bold transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Scan Baru</span>
                </a>
            </div>
        </header>

        <!-- Flash Messages & Main Body -->
        <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
            @if (session('success'))
                <div class="mb-6 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 p-4 text-sm text-emerald-800 dark:text-emerald-200 flex items-start gap-3 shadow-sm" x-data="{ show: true }" x-show="show">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <div class="flex-1 font-medium">{{ session('success') }}</div>
                    <button @click="show = false" class="text-emerald-500 hover:text-emerald-800 dark:hover:text-emerald-200">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-2xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 p-4 text-sm text-rose-800 dark:text-rose-200 flex items-start gap-3 shadow-sm" x-data="{ show: true }" x-show="show">
                    <svg class="w-5 h-5 text-rose-600 dark:text-rose-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <div class="flex-1 font-medium">{{ session('error') }}</div>
                    <button @click="show = false" class="text-rose-500 hover:text-rose-800 dark:hover:text-rose-200">&times;</button>
                </div>
            @endif

            @if (session('info'))
                <div class="mb-6 rounded-2xl bg-blue-50 dark:bg-blue-950/50 border border-blue-200 dark:border-blue-800 p-4 text-sm text-blue-800 dark:text-blue-200 flex items-start gap-3 shadow-sm" x-data="{ show: true }" x-show="show">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    <div class="flex-1 font-medium">{{ session('info') }}</div>
                    <button @click="show = false" class="text-blue-500 hover:text-blue-800 dark:hover:text-blue-200">&times;</button>
                </div>
            @endif

            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>

</body>
</html>
