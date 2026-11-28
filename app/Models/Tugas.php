<?php

namespace App\Models;

use App\Services\Modul4\StatusTugasHandler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'user_id',
        'mata_kuliah_id',
        'judul',
        'deskripsi',
        'tenggat',
        'prioritas',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tenggat' => 'datetime',
            'prioritas' => 'string',
            'status' => 'string',
        ];
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id');
    }

    public function scopeMilik(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeBelumSelesai(Builder $query): Builder
    {
        return $query->where('status', '!=', 'selesai');
    }

    public function scopeUrutTenggat(Builder $query): Builder
    {
        return $query->orderBy('tenggat');
    }

    // --- TAMBAHAN MODUL 4 ---
    public function scopeFilterStatus(Builder $query, string $status): Builder
    {
        if (in_array($status, ['belum_dikerjakan', 'sedang_dikerjakan', 'selesai'], true)) {
            return $query->where('status', $status);
        }

        return $query;
    }

    public function apakahTerlambat(): bool
    {
        return $this->status !== 'selesai' && $this->tenggat !== null && $this->tenggat->isPast();
    }

    public function badgeStatusHtml(): string
    {
        return StatusTugasHandler::buatHandler($this->status)->labelBadge();
    }
}