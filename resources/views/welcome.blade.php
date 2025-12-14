<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>{{ config('app.name', 'Sistem Silat') }}</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  @vite(['resources/css/app.css'])

  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <style>
    [x-cloak] {
      display: none !important;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }
  </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

  <!-- ================= NAVBAR ================= -->
  <nav x-data="{ mobileMenuOpen: false }" class="fixed top-0 left-0 w-full z-50 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

      <div class="font-extrabold text-xl tracking-tight">
        PD<span class="text-indigo-600">Cup</span>
      </div>

      <div class="hidden md:flex items-center gap-3">
        @auth
          <a href="{{ url('/dashboard') }}"
            class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white font-bold text-sm hover:bg-indigo-700 transition">
            Dashboard
          </a>
        @else
          <a href="{{ route('login') }}"
            class="px-5 py-2.5 rounded-xl bg-white border border-slate-200 font-bold text-sm hover:bg-slate-50 transition">
            Masuk
          </a>
          <a href="{{ route('register') }}"
            class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white font-bold text-sm hover:bg-indigo-700 transition">
            Daftar
          </a>
        @endauth
      </div>

      <button @click="mobileMenuOpen = true"
        class="md:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100 transition">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>

    </div>

    <div x-show="mobileMenuOpen" x-cloak x-transition.opacity
      x-effect="document.body.classList.toggle('overflow-hidden', mobileMenuOpen)"
      class="fixed inset-0 z-999 bg-white md:hidden">

      <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200">
        <div class="font-extrabold text-xl">
          PD<span class="text-indigo-600">Cup</span>
        </div>

        <button @click="mobileMenuOpen = false" class="p-2 rounded-lg text-slate-700 hover:bg-slate-100 transition">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <div class="flex flex-col gap-3 px-6 py-8">
        @auth
          <a href="{{ url('/dashboard') }}"
            class="w-full text-center px-5 py-3 rounded-xl bg-indigo-600 text-white font-bold text-sm shadow-sm">
            Dashboard
          </a>
        @else
          <a href="{{ route('login') }}"
            class="w-full text-center px-5 py-3 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-sm hover:bg-slate-50">
            Masuk
          </a>

          <a href="{{ route('register') }}"
            class="w-full text-center px-5 py-3 rounded-xl bg-indigo-600 text-white font-bold text-sm shadow-sm hover:bg-indigo-700">
            Daftar Sekarang
          </a>
        @endauth

        <div class="mt-8 text-center text-xs text-slate-400">
          PD Cup System v1.0
        </div>
      </div>
    </div>
  </nav>

  <!-- ================= MAIN CONTENT ================= -->
  <main class="min-h-screen flex flex-col items-center justify-center pt-24 pb-10 px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-4xl mx-auto mb-16 relative z-10">
      <div
        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-600 text-xs font-bold uppercase tracking-wide mb-6 fade-in-up">
        <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
        Sistem Bagan Pertandingan
      </div>

      <h1
        class="text-4xl sm:text-5xl lg:text-7xl font-extrabold text-slate-900 tracking-tight leading-tight mb-6 fade-in-up delay-100">
        Modernisasi Bagan <br>
        <span class="text-transparent bg-clip-text bg-linear-to-r from-blue-600 via-indigo-600 to-purple-600">Perisai
          Diri</span> Kabupaten Tasimalaya
      </h1>

      <p class="text-lg sm:text-xl text-slate-500 mb-8 max-w-2xl mx-auto fade-in-up delay-200">
        Platform manajemen bagan otomatis.
      </p>

      <div class="flex flex-col sm:flex-row items-center justify-center gap-4 fade-in-up delay-300">
        @auth
          <a href="{{ url('/dashboard') }}"
            class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-indigo-600 text-white font-bold text-lg shadow-xl shadow-indigo-500/30 hover:bg-indigo-700 hover:scale-[1.02] transition-all">Akses
            Dashboard</a>
        @else
          <a href="{{ route('register') }}"
            class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-indigo-600 text-white font-bold text-lg shadow-xl shadow-indigo-500/30 hover:bg-indigo-700 hover:scale-[1.02] transition-all">Mulai
            Sekarang</a>
          <a href="#features"
            class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-white text-slate-700 font-bold text-lg border border-slate-200 shadow-lg hover:border-indigo-300 hover:text-indigo-600 transition-all">Pelajari
            Fitur</a>
        @endauth
      </div>
    </div>

    <div id="features"
      class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-7xl w-full fade-in-up delay-300 relative z-10">
      <div
        class="glass-card p-8 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
        <div
          class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
            </path>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-slate-900 mb-3">Manajemen Atlet</h3>
        <p class="text-slate-500 leading-relaxed">Kelola data ribuan atlet, kontingen, dan kelas tanding dengan mudah.
          Import data massal via Excel dalam hitungan detik.</p>
      </div>
      <div
        class="glass-card p-8 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
        <div
          class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
            </path>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-slate-900 mb-3">Bagan Otomatis</h3>
        <p class="text-slate-500 leading-relaxed">Ucapkan selamat tinggal pada undian manual. Sistem men-generate bagan
          pertandingan (bracket) secara otomatis dan adil.</p>
      </div>
      <div
        class="glass-card p-8 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
        <div
          class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center mb-6 group-hover:bg-purple-600 group-hover:text-white transition-colors">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z">
            </path>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-slate-900 mb-3">Real-time Scoring</h3>
        <p class="text-slate-500 leading-relaxed">Pantau hasil pertandingan secara langsung. Memudahkan operator, juri,
          dan penonton melihat perkembangan turnamen.</p>
      </div>
    </div>
  </main>

  <footer class="py-8 text-center relative z-10">
    <p class="text-sm text-slate-400 font-medium">
      &copy; {{ date('Y') }} Perisai Diri Kab. Tasikmalaya. <span class="hidden sm:inline">|</span>
      <a href="https://instagram.com/yudstwan_" target="_blank"
        class="hover:text-indigo-600 transition-colors">Created by @yudstwan_</a>
    </p>
  </footer>

</body>

</html>
