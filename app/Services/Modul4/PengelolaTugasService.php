<?php

namespace App\Services\Modul4;

use App\Models\MataKuliah;
use App\Models\Tugas;
use Illuminate\Support\Facades\DB;

class PengelolaTugasService extends BaseModulService
{
    // Encapsulation: daftar prioritas valid disimpan private
    private array $prioritasValid = ['rendah', 'sedang', 'tinggi'];

    public function __construct(int $userId)
    {
        parent::__construct($userId, 'Modul 4 - Detail, Edit, Hapus, Status, dan Prioritas');
    }

    // Method untuk memproses perubahan status secara polimorfik
    public function prosesPerubahanStatus(Tugas $tugas, string $statusBaru): Tugas
    {
        $this->validasiKepemilikan($tugas);

        // Polymorphism: memanggil objek handler sesuai status tujuan
        $handler = StatusTugasHandler::buatHandler($statusBaru);
        $dataUpdate = $handler->terapkan($tugas);

        $tugas->update($dataUpdate);

        return $tugas->fresh();
    }

    // Method untuk memperbarui data tugas (Edit - FR-14)
    public function perbaruiTugas(Tugas $tugas, array $data): Tugas
    {
        $this->validasiKepemilikan($tugas);

        if (! in_array($data['prioritas'], $this->prioritasValid, true)) {
            throw new \InvalidArgumentException('Prioritas tugas tidak valid.');
        }

        if (isset($data['status']) && $data['status'] !== $tugas->status) {
            $handler = StatusTugasHandler::buatHandler($data['status']);
            $handler->terapkan($tugas);
        }

        return DB::transaction(function () use ($tugas, $data) {
            $namaMataKuliah = preg_replace('/\s+/', ' ', trim($data['mata_kuliah']));

            $mataKuliah = MataKuliah::milik($this->getUserId())
                ->whereRaw('lower(nama) = ?', [mb_strtolower($namaMataKuliah)])
                ->first();

            if (! $mataKuliah) {
                $mataKuliah = MataKuliah::create([
                    'user_id' => $this->getUserId(),
                    'nama' => $namaMataKuliah,
                ]);
            }

            $tugas->update([
                'mata_kuliah_id' => $mataKuliah->id,
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'tenggat' => $data['tenggat'],
                'prioritas' => $data['prioritas'],
                'status' => $data['status'] ?? $tugas->status,
            ]);

            return $tugas->fresh(['mataKuliah']);
        });
    }

    // Method untuk menghapus tugas secara permanen (Hapus - FR-15, BR-10)
    public function hapusTugas(Tugas $tugas): bool
    {
        $this->validasiKepemilikan($tugas);

        return (bool) $tugas->delete();
    }
}