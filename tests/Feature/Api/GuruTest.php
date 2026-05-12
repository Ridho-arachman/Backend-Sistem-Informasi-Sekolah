<?php

namespace Tests\Feature\Api;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class GuruTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_can_list_guru(): void
    {
        Guru::factory()->count(2)->create();
        $response = $this->getJson('/api/guru');
        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    public function test_can_create_guru(): void
    {
        $response = $this->postJson('/api/guru', [
            'nip' => '19901010202001',
            'nama' => 'Guru Baru',
            'mapel' => 'Biologi',
            'telepon' => '08111111111',
        ]);
        $response->assertStatus(201)
            ->assertJsonPath('data.nip', '19901010202001');
    }

    public function test_can_update_guru(): void
    {
        $guru = Guru::factory()->create(['mapel' => 'Fisika']);
        $response = $this->putJson("/api/guru/{$guru->id}", [
            'nip' => $guru->nip,
            'nama' => $guru->nama,
            'mapel' => 'Kimia',
        ]);
        $response->assertStatus(200)
            ->assertJsonPath('data.mapel', 'Kimia');
    }

    public function test_can_delete_guru(): void
    {
        $guru = Guru::factory()->create();
        $response = $this->deleteJson("/api/guru/{$guru->id}");
        $response->assertStatus(200);
        $this->assertDatabaseMissing('guru', ['id' => $guru->id]);
    }
}
