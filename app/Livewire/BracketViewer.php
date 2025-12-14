<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Game;
use App\Services\BracketService;
use Livewire\Component;
use Livewire\Attributes\Locked;

class BracketViewer extends Component
{
    #[Locked]
    public $categoryId;

    public function mount($categoryId)
    {
        $this->categoryId = $categoryId;
    }

    // Action saat tombol "Menang" diklik
    public function setWinner($gameId, $winnerId)
    {
        $service = new BracketService();
        $game = Game::find($gameId);

        if (!$game) {
            return; // Fail silently or notify
        }

        try {
            $service->updateWinner($game, $winnerId);
            // Refresh data agar tampilan terupdate otomatis (Livewire magic)
            $this->dispatch('match-updated');
        } catch (\Exception $e) {
            // Nanti kita ganti dengan SweetAlert/Toast
            dd($e->getMessage());
        }
    }

    public function finishCompetition()
    {
        // FIX: Cari kategori berdasarkan ID yang tersimpan di property component
        $category = Category::find($this->categoryId);

        if ($category) {
            // Ubah status kategori menjadi 'finished'
            $category->update(['status' => 'finished']);

            // Redirect kembali ke dashboard dengan pesan sukses
            return redirect()->route('dashboard')->with('success', 'Kategori berhasil diselesaikan!');
        }
    }

    public function undoWinner($gameId)
    {
        $service = new BracketService();
        $game = Game::find($gameId);

        if (!$game) return;

        try {
            $service->removeWinner($game);
            $this->dispatch('match-updated'); // Refresh UI
        } catch (\Exception $e) {
            // Tampilkan error menggunakan JS alert standar atau dd sementara
            // Di production gunakan session flash / toaster
            $this->js("alert('" . $e->getMessage() . "')");
        }
    }

    public function render()
    {
        // Kita load data match yang sudah dikelompokkan per ronde
        $category = Category::with(['games.participant1', 'games.participant2', 'games.winner'])
            ->find($this->categoryId);

        $rounds = $category->games->groupBy('round_number');

        return view('livewire.bracket-viewer', [
            'rounds' => $rounds,
            'category' => $category
        ]);
    }
}
