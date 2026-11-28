<?php

namespace App\Services\Modul4;

use App\Models\Tugas;

class StatusSelesai extends StatusTugasHandler
{
    public function __construct()
    {
        parent::__construct('selesai');
    }

    // Polymorphism: override method terapkan()
    public function terapkan(Tugas $tugas): array
    {
        return [
            'status' => $this->kodeStatus,
        ];
    }

    public function labelBadge(): string
    {
        return '<span class="badge bg-success">Selesai</span>';
    }
}