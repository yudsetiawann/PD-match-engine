<div class="min-h-screen bg-slate-50 font-sans text-slate-800 relative pb-20">

  <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
    <div
      class="absolute top-[-10%] right-[20%] w-96 h-96 bg-purple-400/20 rounded-full blur-3xl mix-blend-multiply animate-blob">
    </div>
    <div
      class="absolute bottom-[10%] left-[10%] w-96 h-96 bg-blue-400/20 rounded-full blur-3xl mix-blend-multiply animate-blob animation-delay-2000">
    </div>
  </div>

  <div
    class="sticky top-0 z-30 bg-white/80 backdrop-blur-md border-b border-white/40 shadow-sm transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

        <div class="flex items-center gap-4">
          <a href="{{ route('dashboard') }}"
            class="group flex items-center justify-center w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-500 shadow-sm hover:border-indigo-300 hover:text-indigo-600 hover:shadow-md transition-all">
            <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none"
              stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </a>
          <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Manajemen Peserta</h1>
            <p class="text-sm text-slate-500 font-medium flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
              {{ $category->name }}
            </p>
          </div>
        </div>

        <div class="flex items-center gap-3">
          @if ($category->games()->exists())
            <button wire:click="resetBracket"
              wire:confirm="⚠️ PERINGATAN KERAS:\n\nReset akan MENGHAPUS seluruh bagan dan riwayat pertandingan yang sudah berjalan untuk kategori ini.\n\nApakah Anda benar-benar yakin?"
              class="inline-flex items-center px-4 py-2 bg-rose-50 text-rose-600 border border-rose-200 rounded-xl text-sm font-bold shadow-sm hover:bg-rose-100 hover:text-rose-700 transition-all">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                </path>
              </svg>
              Reset Bagan
            </button>

            <a href="{{ url('/bracket/' . $category->id) }}"
              class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white border border-transparent rounded-xl text-sm font-bold shadow-lg shadow-indigo-500/30 hover:bg-indigo-700 transition-all hover:-translate-y-0.5">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                </path>
              </svg>
              Lihat Bagan
            </a>
          @else
            <button wire:click="generateBracket" @if ($category->participants->count() < 2) disabled @endif
              wire:confirm="Generate bagan pertandingan sekarang? Data peserta akan dikunci setelah ini."
              class="inline-flex items-center px-5 py-2.5 bg-linear-to-r from-indigo-600 to-blue-600 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-500/30 hover:from-indigo-700 hover:to-blue-700 transition-all transform hover:scale-[1.02] active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed disabled:shadow-none">
              <svg class="w-4 h-4 mr-2 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z">
                </path>
              </svg>
              Proses Bagan
            </button>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">

    @if (session('success') || session('error'))
      <div x-data="{ show: true }" x-show="show" x-transition
        class="mb-8 p-4 rounded-2xl border shadow-sm flex items-start justify-between {{ session('success') ? 'bg-emerald-50 border-emerald-200' : 'bg-rose-50 border-rose-200' }}">
        <div class="flex items-center gap-3">
          <div
            class="shrink-0 w-8 h-8 rounded-full flex items-center justify-center {{ session('success') ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }}">
            @if (session('success'))
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            @else
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                </path>
              </svg>
            @endif
          </div>
          <div>
            <h3 class="text-sm font-bold {{ session('success') ? 'text-emerald-800' : 'text-rose-800' }}">
              {{ session('success') ? 'Berhasil' : 'Terjadi Kesalahan' }}
            </h3>
            <p class="text-sm {{ session('success') ? 'text-emerald-600' : 'text-rose-600' }}">
              {{ session('success') ?? session('error') }}</p>
          </div>
        </div>
        <button @click="show = false" class="text-slate-400 hover:text-slate-600"><svg class="w-4 h-4" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg></button>
      </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

      <div class="lg:col-span-1 space-y-6">

        <div
          class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden relative">
          <div class="absolute top-0 left-0 w-1 h-full bg-blue-500"></div>
          <div class="p-6">
            <div class="flex items-center gap-3 mb-5">
              <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                  </path>
                </svg>
              </div>
              <div>
                <h3 class="font-bold text-slate-800">Input Manual</h3>
                <p class="text-xs text-slate-500">Tambah peserta satu per satu</p>
              </div>
            </div>

            <form wire:submit.prevent="saveManual" class="space-y-4">
              <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5 ml-1">Nama
                  Atlet</label>
                <input type="text" wire:model="name"
                  class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3 px-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200 transition-all"
                  placeholder="Nama Lengkap">
                @error('name')
                  <p class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label
                  class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5 ml-1">Kontingen</label>
                <input type="text" wire:model="contingent"
                  class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3 px-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200 transition-all"
                  placeholder="Contoh: Perguruan / Sekolah">
                @error('contingent')
                  <p class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</p>
                @enderror
              </div>

              <button type="submit"
                class="w-full flex justify-center items-center py-3 px-4 rounded-xl bg-blue-600 text-white text-sm font-bold shadow-lg shadow-blue-500/30 hover:bg-blue-700 hover:scale-[1.02] active:scale-95 transition-all">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Tambah Peserta
              </button>
            </form>
          </div>
        </div>

        <div
          class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden relative">
          <div class="absolute top-0 left-0 w-1 h-full bg-emerald-500"></div>
          <div class="p-6">
            <div class="flex items-center gap-3 mb-5">
              <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                  </path>
                </svg>
              </div>
              <div>
                <h3 class="font-bold text-slate-800">Import Excel</h3>
                <p class="text-xs text-slate-500">Upload data massal</p>
              </div>
            </div>

            <form wire:submit.prevent="importExcel">
              <label class="block mb-4 cursor-pointer group">
                <input type="file" wire:model="excelFile" class="hidden" />
                <div
                  class="w-full h-32 border-2 border-dashed border-slate-300 rounded-xl bg-slate-50 flex flex-col items-center justify-center text-center p-4 transition-all group-hover:border-emerald-500 group-hover:bg-emerald-50/30">
                  <svg class="w-8 h-8 text-slate-400 group-hover:text-emerald-500 mb-2 transition-colors"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                  </svg>
                  <span class="text-sm font-medium text-slate-600 group-hover:text-emerald-700">
                    @if ($excelFile)
                      <span
                        class="font-bold text-emerald-600 break-all">{{ $excelFile->getClientOriginalName() }}</span>
                    @else
                      Klik untuk upload Excel
                    @endif
                  </span>
                  <span class="text-xs text-slate-400 mt-1">.xlsx, .xls only</span>
                </div>
              </label>

              @error('excelFile')
                <p class="text-rose-500 text-xs font-bold mb-3 text-center bg-rose-50 py-1 rounded-lg">
                  {{ $message }}</p>
              @enderror

              <button type="submit"
                class="w-full py-3 px-4 rounded-xl bg-emerald-600 text-white text-sm font-bold shadow-lg shadow-emerald-500/30 hover:bg-emerald-700 hover:scale-[1.02] active:scale-95 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                <span wire:loading.remove wire:target="importExcel">Proses Import</span>
                <span wire:loading wire:target="importExcel" class="flex items-center justify-center gap-2">
                  <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                      stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                  </svg>
                  Mengupload...
                </span>
              </button>
            </form>
          </div>
        </div>

      </div>

      <div class="lg:col-span-2">
        <div
          class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden min-h-125 flex flex-col">
          <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
            <div>
              <h3 class="font-bold text-slate-800 text-lg">Daftar Peserta</h3>
              <p class="text-xs text-slate-500">Data atlet yang terdaftar di kategori ini</p>
            </div>
            <span
              class="px-3 py-1 rounded-full bg-white border border-slate-200 text-xs font-bold text-indigo-600 shadow-sm">
              Total: {{ $participants->count() }}
            </span>
          </div>

          <div class="overflow-x-auto flex-1">
            <table class="min-w-full divide-y divide-slate-100">
              <thead>
                <tr class="bg-slate-50/30">
                  <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider w-16">No
                  </th>
                  <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Atlet</th>
                  <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Kontingen
                  </th>
                  <th class="px-6 py-4 text-right text-xs font-bold text-slate-400 uppercase tracking-wider">Aksi</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-slate-100">
                @forelse($participants as $index => $p)
                  <tr class="group hover:bg-indigo-50/30 transition-colors duration-200">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-400">
                      {{ $loop->iteration }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="flex items-center">
                        <div
                          class="h-9 w-9 rounded-full bg-linear-to-br from-indigo-100 to-purple-100 text-indigo-700 flex items-center justify-center text-xs font-bold border-2 border-white shadow-sm mr-3">
                          {{ substr($p->name, 0, 2) }}
                        </div>
                        <div class="text-sm font-bold text-slate-700 group-hover:text-indigo-700 transition-colors">
                          {{ $p->name }}
                        </div>
                      </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                        {{ $p->contingent }}
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                      <button wire:click="delete({{ $p->id }})" wire:loading.attr="disabled"
                        wire:confirm="Hapus peserta {{ $p->name }}?"
                        class="text-slate-400 hover:text-rose-600 p-2 hover:bg-rose-50 rounded-lg transition-all"
                        title="Hapus Peserta">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                          </path>
                        </svg>
                      </button>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="px-6 py-16 text-center">
                      <div class="flex flex-col items-center justify-center">
                        <div class="h-20 w-20 bg-slate-50 rounded-full flex items-center justify-center mb-3">
                          <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                          </svg>
                        </div>
                        <p class="text-slate-500 font-medium">Belum ada peserta terdaftar.</p>
                        <p class="text-slate-400 text-xs mt-1">Gunakan form di sebelah kiri untuk menambah data.</p>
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
</div>
