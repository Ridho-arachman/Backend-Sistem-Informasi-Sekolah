<?php

namespace Tests\Unit\Services;

use App\Models\Guru;
use App\Services\GuruService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruServiceTest extends TestCase
{
    use RefreshDatabase;

    protected GuruService $guruService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->guruService = new GuruService();
    }

    public function test_it_can_create_guru(): void
    {
        $guru = $this->guruService->create([
            'nip' => '19880101202001',
            'nama' => 'Pak Budi',
            'mapel' => 'Matematika',
            'telepon' => '08123456789',
        ]);

        $this->assertInstanceOf(Guru::class, $guru);
        $this->assertDatabaseHas('guru', ['nip' => '19880101202001']);
    }

    public function test_it_can_get_all_guru_with_user_relation(): void
    {
        Guru::factory()->count(2)->create();
        $all = $this->guruService->getAll();
        $this->assertCount(2, $all);
        $this->assertTrue($all->first()->relationLoaded('user'));
    }

    public function test_it_can_update_guru(): void
    {
        $guru = Guru::factory()->create(['nama' => 'Old']);
        $updated = $this->guruService->update($guru->id, ['nama' => 'New']);
        $this->assertEquals('New', $updated->nama);
    }

    public function test_it_can_delete_guru(): void
    {
        $guru = Guru::factory()->create();
        $this->guruService->delete($guru->id);
        $this->assertDatabaseMissing('guru', ['id' => $guru->id]);
    }
}
