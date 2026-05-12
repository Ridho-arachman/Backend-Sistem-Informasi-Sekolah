<?php

namespace Tests\Feature\Api;

use App\Models\Kelas;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class KelasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_can_list_all_kelas(): void
    {
        Kelas::factory()->count(2)->create();
        $response = $this->getJson('/api/kelas');
        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    public function test_can_create_kelas(): void
    {
        $response = $this->postJson('/api/kelas', ['nama' => 'X RPL 1']);
        $response->assertStatus(201)
            ->assertJsonPath('data.nama', 'X RPL 1');
    }

    public function test_can_assign_wali_kelas(): void
    {
        $kelas = Kelas::factory()->create();
        $guru = Guru::factory()->create();
        $response = $this->putJson("/api/kelas/{$kelas->id}", [
            'nama' => $kelas->nama,
            'wali_kelas_id' => $guru->id,
        ]);
        $response->assertStatus(200)
            ->assertJsonPath('data.wali_kelas.id', $guru->id);
    }

    public function test_show_kelas_with_siswa(): void
    {
        $kelas = Kelas::factory()->hasSiswa(2)->create();
        $response = $this->getJson("/api/kelas/{$kelas->id}");
        $response->assertStatus(200)
            ->assertJsonCount(2, 'data.siswa');
    }

    public function test_delete_kelas(): void
    {
        $kelas = Kelas::factory()->create();
        $response = $this->deleteJson("/api/kelas/{$kelas->id}");
        $response->assertStatus(200);
        $this->assertDatabaseMissing('kelas', ['id' => $kelas->id]);
    }
}
