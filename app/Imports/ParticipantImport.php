<?php

namespace App\Imports;

use App\Models\Participant;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow; // Opsional: jika pakai header

class ParticipantImport implements ToModel
{
    protected $categoryId;

    public function __construct($categoryId)
    {
        $this->categoryId = $categoryId;
    }

    /**
     * Asumsi format Excel tanpa Header:
     * Kolom A (0) = Nama Peserta
     * Kolom B (1) = Kontingen
     */
    public function model(array $row)
    {
        // Skip jika baris kosong
        if (!isset($row[0])) {
            return null;
        }

        return new Participant([
            'category_id' => $this->categoryId,
            'name'        => $row[0],
            'contingent'  => $row[1] ?? '-', // Default dash jika kosong
        ]);
    }
}
