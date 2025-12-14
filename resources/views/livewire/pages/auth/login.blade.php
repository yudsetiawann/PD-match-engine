<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component {
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();
        $this->form->authenticate();
        Session::regenerate();
        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
  <div class="mb-8 text-center">
    <h2 class="text-2xl font-bold text-slate-900">Selamat Datang</h2>
    <p class="text-sm text-slate-500 mt-1">Masukan akun operator anda untuk melanjutkan.</p>
  </div>

  <x-auth-session-status class="mb-4" :status="session('status')" />

  <form wire:submit="login" class="space-y-5">

    <div class="relative group">
      <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5 ml-1">Email
        Address</label>
      <div class="relative">
        <div
          class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-500 transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207">
            </path>
          </svg>
        </div>
        <input wire:model="form.email" id="email" type="email" name="email" required autofocus
          autocomplete="username"
          class="block w-full pl-10 pr-3 py-2.5 border border-slate-200 rounded-xl leading-5 bg-slate-50/50 text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 sm:text-sm transition-all shadow-sm"
          placeholder="nama@email.com">
      </div>
      <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
    </div>

    <div class="relative group">
      <label for="password"
        class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5 ml-1">Password</label>
      <div class="relative">
        <div
          class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-500 transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
            </path>
          </svg>
        </div>
        <input wire:model="form.password" id="password" type="password" name="password" required
          autocomplete="current-password"
          class="block w-full pl-10 pr-3 py-2.5 border border-slate-200 rounded-xl leading-5 bg-slate-50/50 text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 sm:text-sm transition-all shadow-sm"
          placeholder="••••••••">
      </div>
      <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
    </div>

    <div class="flex items-center justify-between mt-4">
      <label for="remember" class="inline-flex items-center cursor-pointer">
        <input wire:model="form.remember" id="remember" type="checkbox"
          class="rounded-md border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500 cursor-pointer">
        <span class="ms-2 text-sm text-slate-600 font-medium">{{ __('Ingat Saya') }}</span>
      </label>

      @if (Route::has('password.request'))
        <a class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition-colors"
          href="{{ route('password.request') }}" wire:navigate>
          {{ __('Lupa Password?') }}
        </a>
      @endif
    </div>

    <div class="pt-2">
      <button type="submit"
        class="relative w-full overflow-hidden rounded-xl bg-linear-to-r from-blue-600 to-indigo-600 py-3 px-4 text-sm font-bold text-white shadow-lg shadow-indigo-500/30 transition-all hover:from-blue-700 hover:to-indigo-700 hover:scale-[1.02] active:scale-95 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
        Masuk Sistem
        <div
          class="absolute inset-0 -translate-x-full bg-linear-to-r from-transparent via-white/20 to-transparent group-hover:animate-shimmer">
        </div>
      </button>
    </div>

    <div class="mt-6 text-center">
      <p class="text-sm text-slate-500">Belum punya akun?
        <a href="{{ route('register') }}" wire:navigate
          class="font-bold text-indigo-600 hover:text-indigo-800 transition-colors">Daftar Operator</a>
      </p>
    </div>
  </form>
</div>
