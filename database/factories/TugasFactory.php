<?php

namespace Database\Factories;

use App\Models\MataKuliah;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Tugas> */
class TugasFactory extends Factory
{
    public function definition(): array
    {
        $user = User::factory()->create();
        $mataKuliah = MataKuliah::create(['user_id' => $user->id, 'nama' => fake()->words(2, true)]);

        return [
            'user_id' => $user->id,
            'mata_kuliah_id' => $mataKuliah->id,
            'judul' => fake()->sentence(4),
            'deskripsi' => fake()->optional()->paragraph(),
            'tenggat' => now()->addDays(fake()->numberBetween(1, 14)),
            'prioritas' => fake()->randomElement(['rendah', 'sedang', 'tinggi']),
            'status' => 'belum_dikerjakan',
        ];
    }
}
