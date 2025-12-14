<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>{{ $title ?? 'Sistem Pertandingan Silat' }}</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .glass-nav {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
    }
  </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased relative min-h-screen overflow-x-hidden">

  <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
    <div
      class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-blue-400/20 rounded-full blur-3xl mix-blend-multiply animate-blob">
    </div>
    <div
      class="absolute top-[-10%] right-[-10%] w-96 h-96 bg-indigo-400/20 rounded-full blur-3xl mix-blend-multiply animate-blob animation-delay-2000">
    </div>
    <div
      class="absolute bottom-[-20%] left-[20%] w-96 h-96 bg-emerald-400/20 rounded-full blur-3xl mix-blend-multiply animate-blob animation-delay-4000">
    </div>
  </div>

  <nav class="fixed top-0 w-full z-50 glass-nav border-b border-white/40 shadow-xs transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16 items-center">
        <div class="flex items-center gap-3">
          {{-- <div
            class="w-8 h-8 rounded-lg bg-linear-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white font-bold shadow-lg shadow-blue-500/30">
            PD
          </div> --}}
          <a href="{{ route('dashboard') }}"
            class="font-bold text-xl tracking-tight text-slate-800 hover:text-indigo-600 transition-colors">
            PD<span class="text-indigo-600">Cup</span>
          </a>
        </div>

        <div class="relative" x-data="{ open: false }">

          <button @click="open = !open" class="flex items-center gap-3 focus:outline-none group">

            <div class="hidden md:flex flex-col items-end">
              <span class="text-sm font-bold text-slate-700 group-hover:text-indigo-600 transition-colors">
                {{ Auth::user()->name ?? 'Administrator' }}
              </span>
              <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">
                Operator Panel
              </span>
            </div>

            <div
              class="w-10 h-10 rounded-full bg-slate-200 border-2 border-white shadow-sm overflow-hidden transition-all group-hover:border-indigo-200 group-hover:shadow-indigo-500/20 ring-2 ring-transparent group-focus:ring-indigo-500/30">
              <img
                src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'A') }}&background=4f46e5&color=fff&size=128"
                alt="Avatar" class="w-full h-full object-cover">
            </div>
          </button>

          <div x-show="open" @click.outside="open = false" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
            class="absolute right-0 mt-3 w-56 bg-white/90 backdrop-blur-xl rounded-2xl shadow-xl border border-white/50 ring-1 ring-slate-900/5 py-2 z-50 origin-top-right"
            style="display: none;">

            <div class="px-4 py-3 border-b border-slate-100 mb-1">
              <p class="text-sm font-bold text-slate-800 truncate">{{ Auth::user()->name ?? 'User' }}</p>
              <p class="text-xs text-slate-500 truncate font-medium">{{ Auth::user()->email ?? 'email@example.com' }}
              </p>
            </div>

            @if (Route::has('profile.edit'))
              <a href="{{ route('profile.edit') }}"
                class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Profile Saya
              </a>
            @endif

            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();"
                class="flex items-center gap-2 px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50 hover:text-rose-700 transition-colors font-semibold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                  </path>
                </svg>
                Log Out
              </a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <main class="pt-24 pb-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    {{ $slot }}
  </main>

  <style>
    @keyframes blob {
      0% {
        transform: translate(0px, 0px) scale(1);
      }

      33% {
        transform: translate(30px, -50px) scale(1.1);
      }

      66% {
        transform: translate(-20px, 20px) scale(0.9);
      }

      100% {
        transform: translate(0px, 0px) scale(1);
      }
    }

    .animate-blob {
      animation: blob 7s infinite;
    }

    .animation-delay-2000 {
      animation-delay: 2s;
    }

    .animation-delay-4000 {
      animation-delay: 4s;
    }
  </style>

  <footer class="py-4 border-t border-slate-200/60 bg-white/40 backdrop-blur-sm relative z-10">
    <div class="max-w-7xl mx-auto px-4 flex flex-col items-center justify-center gap-2">

      <div class="flex items-center gap-1.5 text-sm font-medium text-slate-500">
        <span>Created with</span>
        <svg class="w-4 h-4 text-rose-500 fill-rose-500 animate-pulse" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0"
            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
        </svg>
        <span>by</span>

        <a href="https://instagram.com/yudstwan_" target="_blank" rel="noopener noreferrer"
          class="group flex items-center gap-1 ml-1 hover:bg-slate-100 px-2 py-1 rounded-full transition-all duration-300">

          <svg class="w-4 h-4 text-purple-600 group-hover:scale-110 transition-transform" fill="currentColor"
            viewBox="0 0 24 24">
            <path
              d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
          </svg>
          <span
            class="font-bold bg-linear-to-r from-purple-600 to-rose-500 bg-clip-text text-transparent group-hover:from-purple-700 group-hover:to-rose-600">
            @yudstwan_
          </span>
        </a>
      </div>

      <p class="text-xs text-slate-400 font-medium">
        &copy; {{ date('Y') }} Perisai Diri Kab. Tasimalaya.
      </p>
    </div>
  </footer>

</body>

</html>
</body>

</html>
