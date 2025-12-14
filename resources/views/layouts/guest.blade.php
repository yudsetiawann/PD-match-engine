<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('app.name', 'Sistem Silat') }}</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.5);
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
  </style>
</head>

<body
  class="font-sans text-slate-900 antialiased bg-slate-50 relative min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 overflow-hidden">

  <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
    <div
      class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-blue-400/30 rounded-full blur-3xl mix-blend-multiply animate-blob">
    </div>
    <div
      class="absolute top-[-10%] right-[-10%] w-96 h-96 bg-indigo-400/30 rounded-full blur-3xl mix-blend-multiply animate-blob animation-delay-2000">
    </div>
    <div
      class="absolute bottom-[-20%] left-[20%] w-96 h-96 bg-purple-400/30 rounded-full blur-3xl mix-blend-multiply animate-blob animation-delay-4000">
    </div>
  </div>

  <div class="mb-6 text-center z-10">
    <a href="/" wire:navigate class="inline-flex flex-col items-center group">
      <div
        class="w-16 h-16 rounded-2xl bg-linear-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white font-bold text-3xl shadow-lg shadow-blue-500/30 transform group-hover:scale-110 transition-transform duration-300">
        PD
      </div>
      <span class="mt-3 text-2xl font-extrabold text-slate-800 tracking-tight">PD<span
          class="text-indigo-600">Cup</span></span>
    </a>
  </div>

  <div class="w-full sm:max-w-md px-8 py-10 glass-card shadow-xl shadow-slate-200/50 sm:rounded-3xl relative z-10">
    {{ $slot }}
  </div>

  <div class="mt-8 text-center text-xs text-slate-400 font-medium z-10">
    &copy; {{ date('Y') }} Perisai Diri Kab. Tasikmalaya. All rights reserved.
  </div>
</body>

</html>
