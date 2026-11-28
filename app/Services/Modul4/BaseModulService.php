<?php

namespace App\Services\Modul4;

use App\Models\Tugas;
use Illuminate\Auth\Access\AuthorizationException;

abstract class BaseModulService
{
    // Encapsulation: properti private & protected
    private int $userId;
    protected string $namaModul;

    // Constructor
    public function __construct(int $userId, string $namaModul = 'Modul 4 - Pengelolaan Tugas')
    {
        $this->setUserId($userId);
        $this->namaModul = $namaModul;
    }

    // Setter dengan validasi (Encapsulation)
    public function setUserId(int $userId): void
    {
        if ($userId <= 0) {
            throw new \InvalidArgumentException('ID pengguna tidak valid.');
        }
        $this->userId = $userId;
    }

    // Getter (Encapsulation)
    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getNamaModul(): string
    {
        return $this->namaModul;
    }

    // Method protected yang diwariskan ke child class
    protected function validasiKepemilikan(Tugas $tugas): void
    {
        if ($tugas->user_id !== $this->userId) {
            throw new AuthorizationException('Anda tidak memiliki akses ke tugas ini.');
        }
    }
}