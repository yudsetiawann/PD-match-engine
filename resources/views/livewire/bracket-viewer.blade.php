<div
  class="min-h-screen bg-slate-50 font-sans overflow-hidden flex flex-col relative print:bg-white print:min-h-0 print:overflow-visible">

  <style>
    @media print {

      /* Set ke Portrait sesuai permintaan */
      @page {
        size: portrait;
        margin: 10mm;
      }

      body {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
        background: white;
      }

      /* Sembunyikan elemen navigasi saat print */
      .no-print,
      nav,
      header button,
      header a {
        display: none !important;
      }

      /* Header statis agar tidak menutupi bagan */
      header {
        position: static !important;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding-bottom: 0 !important;
      }

      /* Reset container agar bisa melebar ke kanan (terpotong) */
      main {
        overflow: visible !important;
        padding: 0 !important;
        margin: 0 !important;
      }

      .bracket-scroll-container {
        display: block !important;
        width: auto !important;
      }

      /* Paksa bagan tetap lurus ke samping, biarkan terpotong kertas */
      .bracket-wrapper {
        display: flex !important;
        flex-wrap: nowrap !important;
        width: max-content !important;
        /* Kunci: konten selebar aslinya */
      }

      /* Hilangkan bayangan & interaksi tombol saat print */
      button[wire\:click],
      .group:hover {
        transform: none !important;
        box-shadow: none !important;
      }

      /* Styling warna cetak */
      * {
        color: black !important;
        text-shadow: none !important;
      }

      .bg-blue-500 {
        background-color: #3b82f6 !important;
      }

      .bg-rose-500 {
        background-color: #f43f5e !important;
      }

      .bg-emerald-500 {
        background-color: #10b981 !important;
      }
    }
  </style>

  <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none no-print">
    <div
      class="absolute top-[20%] left-[10%] w-96 h-96 bg-blue-400/10 rounded-full blur-3xl mix-blend-multiply animate-pulse">
    </div>
    <div
      class="absolute bottom-[20%] right-[10%] w-96 h-96 bg-red-400/10 rounded-full blur-3xl mix-blend-multiply animate-pulse">
    </div>
  </div>

  <header
    class="sticky top-0 z-50 w-full bg-white/80 backdrop-blur-md border-b border-white/40 shadow-sm transition-all no-print">
    <div class="max-w-full px-6 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4">

      <div class="flex items-center gap-4">
        <a href="{{ route('dashboard') }}"
          class="group flex items-center justify-center w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-500 shadow-sm hover:border-indigo-300 hover:text-indigo-600 hover:shadow-md transition-all">
          <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
          </svg>
        </a>

        <div>
          <h1 class="text-xl font-extrabold text-slate-800 tracking-tight leading-none">{{ $category->name }}</h1>
          <div class="flex items-center gap-2 mt-1.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">
            <span
              class="bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded border border-indigo-100">{{ $category->gender == 'male' ? 'Putera' : 'Puteri' }}</span>
            <span class="w-1 h-1 rounded-full bg-slate-300"></span>
            <span>Kelas {{ $category->class }}</span>
            <span class="w-1 h-1 rounded-full bg-slate-300"></span>
            <span>{{ $category->age_group }}</span>
          </div>
        </div>
      </div>

      <div class="flex items-center gap-3">

        @if ($category->status == 'active')
          <button wire:click="finishCompetition"
            wire:confirm="⚠️ KONFIRMASI PENTING:\n\nApakah Anda yakin seluruh pertandingan di kategori ini sudah selesai?\nStatus akan dikunci menjadi SELESAI dan pemenang akan ditetapkan."
            class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-emerald-600 rounded-xl text-sm font-bold text-white shadow-sm hover:bg-emerald-700 hover:shadow-emerald-500/30 transition-all focus:ring-2 focus:ring-emerald-500/20 gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Selesaikan
          </button>
        @endif

        <button onclick="window.print()"
          class="inline-flex items-center px-4 py-2 bg-slate-800 text-white border border-transparent rounded-xl text-sm font-bold shadow-lg shadow-slate-500/30 hover:bg-slate-900 transition-all hover:-translate-y-0.5">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
            </path>
          </svg>
          Cetak
        </button>

        <button wire:click="$refresh"
          class="inline-flex items-center px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-600 shadow-sm hover:bg-slate-50 hover:text-indigo-600 transition-all focus:ring-2 focus:ring-indigo-500/20">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
            </path>
          </svg>
        </button>
      </div>
    </div>
  </header>

  <div class="hidden print:block mb-6 border-b-2 border-slate-800 pb-4">
    <h1 class="text-2xl font-bold text-black uppercase">Bagan Pertandingan Silat</h1>
    <p class="text-sm font-bold mt-1">
      {{ $category->name }} | {{ $category->gender == 'male' ? 'PUTERA' : 'PUTERI' }} | KELAS {{ $category->class }} |
      {{ $category->age_group }}
    </p>
  </div>

  <main
    class="flex-1 overflow-auto cursor-grab active:cursor-grabbing p-8 print:p-0 print:cursor-default bracket-scroll-container">
    <div class="inline-flex flex-row gap-12 min-w-full pb-10 bracket-wrapper">
      @foreach ($rounds as $roundNumber => $games)
        <div class="flex flex-col min-w-[320px] {{ $loop->last ? 'justify-center' : 'justify-around' }} relative z-10">

          <div class="text-center mb-6 sticky top-0 z-20 print:static">
            <span
              class="inline-block px-4 py-1.5 rounded-full text-xs font-bold tracking-widest uppercase shadow-sm border
                            {{ $loop->last
                                ? 'bg-amber-100 text-amber-700 border-amber-200'
                                : ($loop->remaining == 1
                                    ? 'bg-indigo-100 text-indigo-700 border-indigo-200'
                                    : 'bg-slate-100 text-slate-600 border-slate-200') }}">
              @if ($loop->last)
                🏆 Final Match
              @elseif($loop->remaining == 1)
                Semifinal
              @else
                Ronde {{ $roundNumber }}
              @endif
            </span>
          </div>

          <div class="flex flex-col justify-around h-full gap-8">
            @foreach ($games as $game)
              <div class="relative group break-inside-avoid">

                <div
                  class="bg-white rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border border-slate-100 overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-1 print:shadow-none print:border-slate-400 print:rounded-lg">

                  <div
                    class="px-4 py-2 flex justify-between items-center bg-slate-50/80 border-b border-slate-100 print:bg-slate-100 print:border-slate-300">
                    <span class="text-[10px] font-bold text-slate-400 font-mono tracking-wider">MATCH
                      #{{ $game->match_number }}</span>
                    @if ($game->is_bye)
                      <span
                        class="text-[10px] bg-orange-100 text-orange-600 px-2 py-0.5 rounded font-bold print:border print:border-orange-200">BYE</span>
                    @elseif($game->status == 'completed')
                      <div class="flex items-center gap-2">
                        <span class="flex items-center text-[10px] font-bold text-emerald-600">
                          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1 print:hidden"></span> SELESAI
                        </span>
                        @if (!$game->is_bye)
                          <button wire:click="undoWinner({{ $game->id }})"
                            wire:confirm="Batalkan hasil pertandingan ini?"
                            class="no-print text-[10px] text-slate-400 hover:text-rose-500 underline decoration-slate-300 hover:decoration-rose-500 transition-colors"
                            title="Reset Hasil">
                            (Batal)
                          </button>
                        @endif
                      </div>
                    @else
                      <span
                        class="flex items-center text-[10px] font-bold text-blue-600 animate-pulse print:animate-none print:text-slate-500">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-1 no-print"></span> LIVE
                      </span>
                    @endif
                  </div>

                  <div class="flex flex-col">

                    <div
                      class="relative px-4 py-3 border-b border-slate-50 transition-colors print:border-slate-300
                                            {{ $game->winner_id == $game->participant_1_id ? 'bg-linear-to-r from-emerald-50 to-white print:bg-emerald-50' : ($game->status == 'completed' ? 'opacity-50 grayscale-[0.5] print:grayscale-0' : '') }}">

                      <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-500 print:bg-blue-500!important"></div>

                      <div class="flex justify-between items-center">
                        <div class="flex-1 min-w-0 pr-2">
                          <div
                            class="text-sm font-bold truncate {{ $game->winner_id == $game->participant_1_id ? 'text-emerald-800' : 'text-slate-800' }}">
                            {{ $game->participant1->name ?? '..................' }}
                          </div>
                          <div class="text-[10px] font-medium text-slate-400 truncate uppercase">
                            {{ $game->participant1->contingent ?? '-' }}
                          </div>
                        </div>

                        <div class="flex items-center no-print">
                          @if ($game->winner_id == $game->participant_1_id)
                            <div
                              class="w-6 h-6 rounded-full bg-emerald-500 flex items-center justify-center text-white shadow-sm shadow-emerald-200">
                              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                  d="M5 13l4 4L19 7"></path>
                              </svg>
                            </div>
                          @elseif ($game->status != 'completed' && $game->participant_1_id && $game->participant_2_id)
                            <button wire:click="setWinner({{ $game->id }}, {{ $game->participant_1_id }})"
                              wire:confirm="Menangkan Sudut Biru ({{ $game->participant1->name }})?"
                              class="bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-bold px-2.5 py-1 rounded shadow-sm shadow-blue-200 transition-transform active:scale-95">
                              WIN
                            </button>
                          @endif
                        </div>

                        @if ($game->winner_id == $game->participant_1_id)
                          <span class="hidden print:block text-emerald-600 font-bold text-xl">✓</span>
                        @endif
                      </div>
                    </div>

                    <div
                      class="relative px-4 py-3 transition-colors
                                             {{ $game->winner_id == $game->participant_2_id ? 'bg-linear-to-r from-emerald-50 to-white print:bg-emerald-50' : ($game->status == 'completed' ? 'opacity-50 grayscale-[0.5] print:grayscale-0' : '') }}">

                      <div class="absolute left-0 top-0 bottom-0 w-1 bg-rose-500 print:bg-rose-500!important"></div>

                      <div class="flex justify-between items-center">
                        <div class="flex-1 min-w-0 pr-2">
                          <div
                            class="text-sm font-bold truncate {{ $game->winner_id == $game->participant_2_id ? 'text-emerald-800' : 'text-slate-800' }}">
                            {{ $game->participant2->name ?? '..................' }}
                          </div>
                          <div class="text-[10px] font-medium text-slate-400 truncate uppercase">
                            {{ $game->participant2->contingent ?? '-' }}
                          </div>
                        </div>

                        <div class="flex items-center no-print">
                          @if ($game->winner_id == $game->participant_2_id)
                            <div
                              class="w-6 h-6 rounded-full bg-emerald-500 flex items-center justify-center text-white shadow-sm shadow-emerald-200">
                              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                  d="M5 13l4 4L19 7"></path>
                              </svg>
                            </div>
                          @elseif ($game->status != 'completed' && $game->participant_1_id && $game->participant_2_id)
                            <button wire:click="setWinner({{ $game->id }}, {{ $game->participant_2_id }})"
                              wire:confirm="Menangkan Sudut Merah ({{ $game->participant2->name }})?"
                              class="bg-rose-600 hover:bg-rose-700 text-white text-[10px] font-bold px-2.5 py-1 rounded shadow-sm shadow-rose-200 transition-transform active:scale-95">
                              WIN
                            </button>
                          @endif
                        </div>

                        @if ($game->winner_id == $game->participant_2_id)
                          <span class="hidden print:block text-emerald-600 font-bold text-xl">✓</span>
                        @endif
                      </div>
                    </div>

                  </div>
                </div>

                @if (!$loop->parent->last)
                  <div
                    class="absolute top-1/2 -right-12 w-12 h-px bg-slate-300 -z-10 print:border-t print:border-slate-500">
                  </div>
                  @if ($loop->odd)
                    <div
                      class="absolute top-1/2 -right-12 w-px h-[calc(100%+2rem)] bg-slate-300 -z-10 origin-top print:border-r print:border-slate-500">
                    </div>
                  @endif
                @endif

              </div>
            @endforeach
          </div>
        </div>
      @endforeach
    </div>
  </main>
</div>
