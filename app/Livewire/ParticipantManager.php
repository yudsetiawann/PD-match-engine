<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Participant;
use App\Imports\ParticipantImport;
use App\Services\BracketService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

class ParticipantManager extends Component
{
    use WithFileUploads;

    public $categoryId;
    public $category;

    // Form Input Manual
    public $name;
    public $contingent;

    // Form Upload
    public $excelFile;

    public function mount($categoryId)
    {
        $this->categoryId = $categoryId;
        $this->category = Category::findOrFail($categoryId);
    }

    // --- FITUR 1: INPUT MANUAL ---
    public function saveManual()
    {
        // PENTING: Hapus error validasi lama (misal dari form excel)
        $this->resetValidation();

        $this->validate([
            'name' => 'required|string|max:255',
            'contingent' => 'required|string|max:255',
        ]);

        $this->checkBracketLock();

        Participant::create([
            'category_id' => $this->categoryId,
            'name' => $this->name,
            'contingent' => $this->contingent
        ]);

        $this->reset(['name', 'contingent']);
        session()->flash('success', '✅ Peserta berhasil ditambahkan.');
    }

    // --- FITUR 2: IMPORT EXCEL ---
    public function importExcel()
    {
        // PENTING: Hapus error validasi lama (misal dari form manual)
        $this->resetValidation();

        $this->validate([
            'excelFile' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        $this->checkBracketLock();

        try {
            Excel::import(new ParticipantImport($this->categoryId), $this->excelFile);

            $this->reset('excelFile');
            session()->flash('success', '✅ Import Excel berhasil!');
        } catch (\Exception $e) {
            session()->flash('error', '❌ Gagal import: ' . $e->getMessage());
        }
    }

    // --- FITUR 3: HAPUS PESERTA ---
    public function delete($id)
    {
        try {
            $this->checkBracketLock(); // Akan throw error jika bagan ada
            Participant::find($id)->delete();
            session()->flash('success', '🗑️ Peserta dihapus.');
        } catch (\Exception $e) {
            // Tangkap error lock dan tampilkan sebagai flash message merah
            session()->flash('error', $e->getMessage());
        }
    }

    // --- FITUR BARU: RESET BAGAN ---
    public function resetBracket()
    {
        $service = new BracketService();
        try {
            $service->reset($this->category);
            session()->flash('success', '🔄 Bagan berhasil di-reset. Silakan edit peserta.');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function generateBracket()
    {
        $service = new BracketService();
        try {
            $service->generate($this->category);
            return redirect()->to('/bracket/' . $this->categoryId);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    private function checkBracketLock()
    {
        // Cek langsung ke database real-time
        if ($this->category->games()->exists()) {
            // Throw exception agar ditangkap catch di atas
            throw new \Exception('⛔ DATA TERKUNCI: Bagan sudah dibuat. Klik tombol "Reset Bagan" di pojok kanan atas jika ingin mengubah data.');
        }
    }

    public function render()
    {
        return view('livewire.participant-manager', [
            'participants' => Participant::where('category_id', $this->categoryId)->latest()->get()
        ]);
    }
}
