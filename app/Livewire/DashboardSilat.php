<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;

class DashboardSilat extends Component
{
    // Form Inputs
    public $age_group;
    public $class;
    public $gender;

    // Opsi Dropdown (Hardcode agar standar)
    public $ageOptions = [
        'Usia Dini 1',
        'Usia Dini 2',
        'Pra-Remaja (SLTP)',
        'Remaja (SLTA)',
        'Dewasa'
    ];

    public $classOptions = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'Bebas'];

    public $genderOptions = [
        'male' => 'Putera',
        'female' => 'Puteri'
    ];

    public function saveCategory()
    {
        $this->validate([
            'age_group' => 'required',
            'class' => 'required',
            'gender' => 'required',
        ]);

        // Format Nama Otomatis: "Remaja - Kelas A - Putera"
        $genderLabel = $this->genderOptions[$this->gender];
        $name = "{$this->age_group} - Kelas {$this->class} - {$genderLabel}";

        // Cek Duplikasi
        $exists = Category::where('name', $name)->exists();
        if ($exists) {
            session()->flash('error', "Kategori $name sudah ada!");
            return;
        }

        Category::create([
            'name' => $name,
            'age_group' => $this->age_group,
            'class' => $this->class,
            'gender' => $this->gender,
            'status' => 'open'
        ]);

        $this->reset(['age_group', 'class', 'gender']);
        session()->flash('success', "Kategori '$name' berhasil dibuat.");
    }

    public function deleteCategory($id)
    {
        Category::find($id)->delete();
        session()->flash('success', 'Kategori dihapus.');
    }

    public function render()
    {
        // Ambil data kategori, urutkan yang terbaru
        return view('livewire.dashboard-silat', [
            'categories' => Category::withCount('participants')->latest()->get()
        ]);
    }
}
