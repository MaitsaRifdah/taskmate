<?php

namespace App\Services\Modul4;

use App\Models\Tugas;

class StatusBelumDikerjakan extends StatusTugasHandler
{
    public function __construct()
    {
        parent::__construct('belum_dikerjakan');
    }

    // Polymorphism: override method terapkan()
    public function terapkan(Tugas $tugas): array
    {
        // Aturan Bab 5.4 PRD: tugas yang sudah Selesai tidak boleh kembali ke Belum Dikerjakan
        if ($tugas->status === 'selesai') {
            throw new \DomainException(
                'Tugas yang sudah selesai hanya dapat dibuka kembali ke status Sedang Dikerjakan.'
            );
        }

        return [
            'status' => $this->kodeStatus,
        ];
    }

    // Polymorphism: override tampilan badge
    public function labelBadge(): string
    {
        return '<span class="badge bg-secondary">Belum Dikerjakan</span>';
    }
}