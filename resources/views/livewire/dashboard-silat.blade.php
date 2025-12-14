<div class="space-y-10">

  <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 relative">
    <div>
      <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
        Sistem Pertandingan <br>
        <span class="text-transparent bg-clip-text bg-linear-to-r from-blue-600 to-indigo-600">Pencak Silat</span>
      </h1>
      <div class="mt-3 flex items-center gap-2 text-slate-500 font-medium">
        <span class="flex items-center justify-center w-6 h-6 rounded-full bg-indigo-50 text-indigo-500">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
            </path>
          </svg>
        </span>
        Kabupaten Tasikmalaya
      </div>
    </div>

    <div class="flex items-center gap-3">
      <div
        class="px-4 py-2 rounded-xl bg-white/60 backdrop-blur-xs border border-white shadow-xs flex items-center gap-2">
        <span class="relative flex h-3 w-3">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
        </span>
        <span class="text-sm font-bold text-slate-700">Live System</span>
      </div>
    </div>
  </div>

  @if (session('success') || session('error'))
    <div x-data="{ show: true }" x-show="show" x-transition.duration.300ms
      class="relative overflow-hidden rounded-2xl p-4 shadow-lg border-l-4 {{ session('success') ? 'bg-white border-emerald-500 shadow-emerald-500/10' : 'bg-white border-rose-500 shadow-rose-500/10' }}">
      <div class="flex items-start gap-4">
        <div class="shrink-0">
          @if (session('success'))
            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </div>
          @else
            <div class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center text-rose-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </div>
          @endif
        </div>
        <div class="flex-1 pt-1">
          <h3 class="text-sm font-bold {{ session('success') ? 'text-emerald-900' : 'text-rose-900' }}">Notifikasi
            Sistem</h3>
          <p class="mt-1 text-sm text-slate-600">{{ session('success') ?? session('error') }}</p>
        </div>
        <button @click="show = false" class="text-slate-400 hover:text-slate-600 transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
    </div>
  @endif

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

    <div class="lg:col-span-4 lg:sticky lg:top-24 z-10">
      <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden relative">
        <div class="h-1.5 w-full bg-linear-to-r from-blue-500 via-indigo-500 to-purple-500"></div>

        <div class="p-6">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
            </div>
            <div>
              <h2 class="text-lg font-bold text-slate-900">Buat Kategori</h2>
              <p class="text-xs text-slate-500 font-medium">Tambahkan kelas tanding baru</p>
            </div>
          </div>

          <form wire:submit.prevent="saveCategory" class="space-y-5">

            <div class="space-y-4">
              <div class="group">
                <label
                  class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5 group-focus-within:text-indigo-600 transition-colors">Tingkat
                  Usia</label>
                <select wire:model="age_group"
                  class="block w-full rounded-xl border-slate-200 bg-slate-50/50 p-3 text-sm font-semibold text-slate-800 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all shadow-xs">
                  <option value="">Pilih Tingkat...</option>
                  @foreach ($ageOptions as $opt)
                    <option value="{{ $opt }}">{{ $opt }}</option>
                  @endforeach
                </select>
                @error('age_group')
                  <p class="mt-1 text-xs text-rose-500 font-bold flex items-center gap-1"><svg class="w-3 h-3"
                      fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>{{ $message }}</p>
                @enderror
              </div>

              <div class="group">
                <label
                  class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5 group-focus-within:text-indigo-600 transition-colors">Kelas
                  Tanding</label>
                <select wire:model="class"
                  class="block w-full rounded-xl border-slate-200 bg-slate-50/50 p-3 text-sm font-semibold text-slate-800 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all shadow-xs">
                  <option value="">Pilih Kelas...</option>
                  @foreach ($classOptions as $opt)
                    <option value="{{ $opt }}">Kelas {{ $opt }}</option>
                  @endforeach
                </select>
                @error('class')
                  <p class="mt-1 text-xs text-rose-500 font-bold">{{ $message }}</p>
                @enderror
              </div>

              <div class="group">
                <label
                  class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5 group-focus-within:text-indigo-600 transition-colors">Gender</label>
                <div class="grid grid-cols-2 gap-3">
                  @foreach ($genderOptions as $val => $label)
                    <label class="cursor-pointer">
                      <input type="radio" wire:model="gender" value="{{ $val }}" class="peer sr-only">
                      <div
                        class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-center text-sm font-semibold text-slate-600 transition-all hover:bg-white peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:text-indigo-700 peer-checked:shadow-xs">
                        {{ $label }}
                      </div>
                    </label>
                  @endforeach
                </div>
                @error('gender')
                  <p class="mt-1 text-xs text-rose-500 font-bold">{{ $message }}</p>
                @enderror
              </div>
            </div>

            <div class="pt-2">
              <button type="submit"
                class="relative w-full overflow-hidden rounded-xl bg-indigo-600 py-3.5 px-4 text-sm font-bold text-white shadow-lg shadow-indigo-500/30 transition-all hover:bg-indigo-700 hover:scale-[1.02] active:scale-95 focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <span class="relative z-10 flex items-center justify-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                  Simpan Kategori
                </span>
                <div
                  class="absolute inset-0 -translate-x-full bg-linear-to-r from-transparent via-white/20 to-transparent group-hover:animate-shimmer">
                </div>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="lg:col-span-8 space-y-4">

      <div class="flex items-center justify-between px-1">
        <div>
          <h3 class="text-xl font-bold text-slate-800">Daftar Kategori</h3>
          <p class="text-sm text-slate-500">{{ $categories->count() }} kategori terdaftar</p>
        </div>
      </div>

      <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-xs border border-white/60 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full">
            <thead>
              <tr class="border-b border-slate-100 bg-slate-50/50">
                <th scope="col"
                  class="px-6 py-5 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Detail Kategori
                </th>
                <th scope="col"
                  class="px-6 py-5 text-center text-xs font-bold text-slate-400 uppercase tracking-wider">Partisipan
                </th>
                <th scope="col"
                  class="px-6 py-5 text-center text-xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                <th scope="col"
                  class="px-6 py-5 text-right text-xs font-bold text-slate-400 uppercase tracking-wider">Kontrol</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-transparent">
              @forelse($categories as $cat)
                <tr
                  class="group hover:bg-indigo-50/30 transition-colors duration-200 {{ $cat->status == 'finished' ? 'grayscale bg-slate-50' : '' }}">
                  <td class="px-6 py-5">
                    <div class="flex items-center gap-4">
                      <div
                        class="h-10 w-10 rounded-full bg-linear-to-br from-slate-100 to-slate-200 border border-white shadow-xs flex items-center justify-center text-slate-500 font-bold text-xs">
                        #{{ $cat->id }}
                      </div>
                      <div>
                        <div
                          class="text-base font-bold text-slate-800 group-hover:text-indigo-700 transition-colors {{ $cat->status == 'finished' ? 'line-through text-slate-400 decoration-2 decoration-slate-400' : '' }}">
                          {{ $cat->name }}
                        </div>
                        <div class="text-xs font-medium text-slate-400">Kelas {{ $cat->class }} •
                          {{ ucfirst($cat->gender) }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-5 text-center">
                    <div class="inline-flex flex-col items-center">
                      <span
                        class="text-xl font-extrabold {{ $cat->participants_count > 0 ? 'text-indigo-600' : 'text-slate-300' }}">
                        {{ str_pad($cat->participants_count, 2, '0', STR_PAD_LEFT) }}
                      </span>
                      <span class="text-[10px] uppercase font-bold text-slate-400">Atlet</span>
                    </div>
                  </td>
                  <td class="px-6 py-5 text-center">
                    @if ($cat->status == 'open')
                      <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100/50 text-emerald-700 border border-emerald-200 shadow-xs shadow-emerald-500/10">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Open
                      </span>
                    @elseif ($cat->status == 'active')
                      <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-100/50 text-blue-700 border border-blue-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Active
                      </span>
                    @else
                      <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-200 text-slate-600 border border-slate-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span> Selesai
                      </span>
                    @endif
                  </td>
                  <td class="px-6 py-5">
                    <div
                      class="flex items-center justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">

                      <button wire:click="deleteCategory({{ $cat->id }})"
                        wire:confirm="⚠️ PERINGATAN: Menghapus kategori ini akan menghapus data ATLET dan BAGAN pertandingan di dalamnya secara permanen. Lanjutkan?"
                        class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-all"
                        title="Hapus Kategori">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                          </path>
                        </svg>
                      </button>

                      <a href="{{ route('category.participants', $cat->id) }}"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold text-slate-600 bg-white border border-slate-200 shadow-sm hover:border-indigo-300 hover:text-indigo-600 transition-all flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                          </path>
                        </svg>
                        Peserta
                      </a>

                      @if ($cat->status != 'open' || $cat->participants_count >= 2)
                        <a href="{{ url('/bracket/' . $cat->id) }}"
                          class="px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-indigo-600 shadow-md shadow-indigo-500/20 hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all flex items-center gap-1 transform hover:-translate-y-0.5">
                          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                          </svg>
                          {{ $cat->status == 'finished' ? 'Hasil' : 'Bagan' }}
                        </a>
                      @endif
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="px-6 py-16 text-center">
                    <div class="flex flex-col items-center justify-center">
                      <div
                        class="h-24 w-24 bg-slate-50 rounded-full flex items-center justify-center mb-4 border border-slate-100 shadow-inner">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor"
                          viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                          </path>
                        </svg>
                      </div>
                      <h3 class="text-lg font-bold text-slate-900">Belum Ada Kategori</h3>
                      <p class="text-slate-500 text-sm mt-1 max-w-xs mx-auto">Mulai kompetisi dengan membuat kategori
                        baru pada panel di sebelah kiri.</p>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
