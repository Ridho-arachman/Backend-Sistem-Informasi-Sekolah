<?php

namespace Tests\Feature\Api;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SiswaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_can_list_all_siswa(): void
    {
        Siswa::factory()->count(3)->create();
        $response = $this->getJson('/api/siswa');
        $response->assertStatus(200)
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure(['data' => [['id', 'nis', 'nama', 'kelas', 'foto_url']]]);
    }

    public function test_can_create_siswa_without_foto(): void
    {
        $kelas = Kelas::factory()->create();
        $payload = [
            'nis' => '9999',
            'nama' => 'Test Siswa',
            'kelas_id' => $kelas->id,
            'alamat' => 'Jl. Testing'
        ];

        $response = $this->postJson('/api/siswa', $payload);
        $response->assertStatus(201)
            ->assertJsonPath('data.nis', '9999')
            ->assertJsonPath('data.foto_url', null);
        $this->assertDatabaseHas('siswa', ['nis' => '9999']);
    }

    public function test_can_create_siswa_with_foto(): void
    {
        $kelas = Kelas::factory()->create();
        $file = UploadedFile::fake()->image('foto.jpg');

        $response = $this->postJson('/api/siswa', [
            'nis' => '1000',
            'nama' => 'Siswa Foto',
            'kelas_id' => $kelas->id,
            'foto' => $file,
        ]);

        $response->assertStatus(201);
        $this->assertNotNull($response->json('data.foto_url'));
        // Perbaikan: ganti assertExists
        $this->assertTrue(
            Storage::disk('public')->exists('foto-siswa/' . $file->hashName()),
            'File foto harus tersimpan'
        );
    }

    public function test_show_single_siswa(): void
    {
        $siswa = Siswa::factory()->create();
        $response = $this->getJson("/api/siswa/{$siswa->id}");
        $response->assertStatus(200)
            ->assertJsonPath('data.id', $siswa->id);
    }

    public function test_update_siswa(): void
    {
        $siswa = Siswa::factory()->create(['nama' => 'Old']);
        $response = $this->putJson("/api/siswa/{$siswa->id}", [
            'nis' => $siswa->nis,
            'nama' => 'New',
            'kelas_id' => $siswa->kelas_id,
        ]);
        $response->assertStatus(200)
            ->assertJsonPath('data.nama', 'New');
    }

    public function test_delete_siswa(): void
    {
        $siswa = Siswa::factory()->create();
        $response = $this->deleteJson("/api/siswa/{$siswa->id}");
        $response->assertStatus(200)
            ->assertJson(['message' => 'Siswa berhasil dihapus']);
        $this->assertDatabaseMissing('siswa', ['id' => $siswa->id]);
    }

    public function test_validasi_unique_nis(): void
    {
        $siswa = Siswa::factory()->create(['nis' => '123']);
        $kelas = Kelas::factory()->create();
        $response = $this->postJson('/api/siswa', [
            'nis' => '123',
            'nama' => 'Duplikat',
            'kelas_id' => $kelas->id,
        ]);
        $response->assertStatus(422)
            ->assertJsonValidationErrors('nis');
    }
}
