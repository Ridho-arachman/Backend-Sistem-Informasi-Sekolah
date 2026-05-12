<?php

namespace Tests\Unit\Services;

use App\Models\Kelas;
use App\Models\Guru;
use App\Models\Siswa;
use App\Services\KelasService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KelasServiceTest extends TestCase
{
    use RefreshDatabase;

    protected KelasService $kelasService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->kelasService = new KelasService();
    }

    public function test_it_can_create_kelas_without_wali(): void
    {
        $kelas = $this->kelasService->create(['nama' => 'X IPA 1']);
        $this->assertEquals('X IPA 1', $kelas->nama);
        $this->assertNull($kelas->wali_kelas_id);
    }

    public function test_it_can_assign_wali_kelas(): void
    {
        $guru = Guru::factory()->create();
        $kelas = Kelas::factory()->create();
        $updated = $this->kelasService->update($kelas->id, ['wali_kelas_id' => $guru->id]);
        $this->assertEquals($guru->id, $updated->waliKelas->id);
    }

    public function test_it_loads_siswa_relation(): void
    {
        $kelas = Kelas::factory()->has(Siswa::factory()->count(3))->create();
        $found = $this->kelasService->findById($kelas->id);
        $this->assertTrue($found->relationLoaded('siswa'));
        $this->assertCount(3, $found->siswa);
    }

    public function test_it_can_delete_kelas(): void
    {
        $kelas = Kelas::factory()->create();
        $this->kelasService->delete($kelas->id);
        $this->assertDatabaseMissing('kelas', ['id' => $kelas->id]);
    }
}
