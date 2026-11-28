<?php

namespace App\Services\Modul4;

use App\Models\Tugas;

abstract class StatusTugasHandler
{
    // Encapsulation
    protected string $kodeStatus;

    // Constructor
    public function __construct(string $kodeStatus)
    {
        $this->kodeStatus = $kodeStatus;
    }

    public function getKodeStatus(): string
    {
        return $this->kodeStatus;
    }

    // Method abstrak untuk Polymorphism (di-override oleh setiap class anak)
    abstract public function terapkan(Tugas $tugas): array;

    abstract public function labelBadge(): string;

    // Factory method untuk memilih objek anak secara polimorfik
    public static function buatHandler(string $statusTujuan): self
    {
        return match ($statusTujuan) {
            'belum_dikerjakan' => new StatusBelumDikerjakan(),
            'sedang_dikerjakan' => new StatusSedangDikerjakan(),
            'selesai' => new StatusSelesai(),
            default => throw new \InvalidArgumentException("Status '{$statusTujuan}' tidak dikenali."),
        };
    }
}