<?php

namespace Tests\Feature;

use App\Models\MataKuliah;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TugasTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_dapat_membuat_melihat_mengubah_dan_menghapus_tugas(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('tugas.store'), [
            'judul' => 'Makalah Sistem Informasi',
            'mata_kuliah' => 'Basis Data',
            'deskripsi' => 'Mengerjakan bab satu',
            'tenggat' => now()->addDays(2)->format('Y-m-d H:i'),
            'prioritas' => 'tinggi',
        ]);

        $response->assertRedirect(route('tugas.index'));
        $this->assertDatabaseHas('tugas', ['judul' => 'Makalah Sistem Informasi', 'user_id' => $user->id]);

        $tugas = Tugas::where('user_id', $user->id)->firstOrFail();
        $this->actingAs($user)->get(route('tugas.show', $tugas))->assertOk()->assertSee('Makalah Sistem Informasi');

        $this->actingAs($user)->put(route('tugas.update', $tugas), [
            'judul' => 'Makalah Diperbarui',
            'mata_kuliah' => 'Basis Data',
            'deskripsi' => 'Versi baru',
            'tenggat' => now()->addDays(3)->format('Y-m-d H:i'),
            'prioritas' => 'sedang',
            'status' => 'sedang_dikerjakan',
        ])->assertRedirect(route('tugas.show', $tugas));

        $this->assertDatabaseHas('tugas', ['id' => $tugas->id, 'judul' => 'Makalah Diperbarui', 'status' => 'sedang_dikerjakan']);

        $this->actingAs($user)->delete(route('tugas.destroy', $tugas))->assertRedirect(route('tugas.index'));
        $this->assertDatabaseMissing('tugas', ['id' => $tugas->id]);
    }

    public function test_pengguna_tidak_dapat_mengakses_tugas_pengguna_lain(): void
    {
        $pemilik = User::factory()->create();
        $pengguna = User::factory()->create();
        $mataKuliah = MataKuliah::create(['user_id' => $pemilik->id, 'nama' => 'Pemrograman']);
        $tugas = Tugas::create([
            'user_id' => $pemilik->id,
            'mata_kuliah_id' => $mataKuliah->id,
            'judul' => 'Rahasia',
            'tenggat' => now()->addDay(),
            'prioritas' => 'rendah',
            'status' => 'belum_dikerjakan',
        ]);

        $this->actingAs($pengguna)->get(route('tugas.show', $tugas))->assertForbidden();
        $this->actingAs($pengguna)->put(route('tugas.update', $tugas), [
            'judul' => 'Diubah orang lain',
            'mata_kuliah' => 'Pemrograman',
            'tenggat' => now()->addDays(2)->format('Y-m-d H:i'),
            'prioritas' => 'tinggi',
            'status' => 'selesai',
        ])->assertForbidden();
        $this->actingAs($pengguna)->delete(route('tugas.destroy', $tugas))->assertForbidden();

        $this->actingAs($pengguna)->get(route('tugas.index'))->assertOk()->assertDontSee('Rahasia');
    }
}
