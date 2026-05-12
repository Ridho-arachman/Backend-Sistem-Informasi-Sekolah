<?php

namespace Tests\Unit\Services;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Services\SiswaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiswaServiceTest extends TestCase
{
    use RefreshDatabase;

    protected SiswaService $siswaService;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->siswaService = new SiswaService();
    }

    public function test_it_can_create_siswa_without_foto(): void
    {
        $kelas = Kelas::factory()->create();
        $data = [
            'nis' => '12345',
            'nama' => 'Budi',
            'kelas_id' => $kelas->id,
            'alamat' => 'Jl. Mawar'
        ];

        $siswa = $this->siswaService->create($data);

        $this->assertInstanceOf(Siswa::class, $siswa);
        $this->assertDatabaseHas('siswa', ['nis' => '12345', 'nama' => 'Budi']);
        $this->assertNull($siswa->foto);
    }

    public function test_it_can_create_siswa_with_foto(): void
    {
        $kelas = Kelas::factory()->create();
        $file = UploadedFile::fake()->image('foto.jpg');

        $siswa = $this->siswaService->create([
            'nis' => '111',
            'nama' => 'Ani',
            'kelas_id' => $kelas->id,
        ], $file);

        // Ganti assertExists dengan assertTrue(exists())
        $this->assertTrue(
            Storage::disk('public')->exists('foto-siswa/' . $file->hashName()),
            'Foto seharusnya ada di storage'
        );
        $this->assertNotNull($siswa->foto);
    }

    public function test_it_can_get_all_siswa(): void
    {
        Kelas::factory()->has(Siswa::factory()->count(3))->create();
        $all = $this->siswaService->getAll();
        $this->assertCount(3, $all);
        $this->assertInstanceOf(Siswa::class, $all->first());
        $this->assertTrue($all->first()->relationLoaded('kelas'));
    }

    public function test_it_can_find_siswa_by_id(): void
    {
        $siswa = Siswa::factory()->create();
        $found = $this->siswaService->findById($siswa->id);
        $this->assertEquals($siswa->id, $found->id);
        $this->assertTrue($found->relationLoaded('kelas'));
    }

    public function test_it_throws_exception_when_siswa_not_found(): void
    {
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        $this->siswaService->findById(999);
    }

    public function test_it_can_update_siswa_with_new_foto_and_delete_old_one(): void
    {
        $oldFile = UploadedFile::fake()->image('old.jpg');
        $siswa = $this->siswaService->create([
            'nis' => '222',
            'nama' => 'Updatable',
            'kelas_id' => Kelas::factory()->create()->id,
        ], $oldFile);

        $oldPath = $siswa->foto;
        $this->assertTrue(Storage::disk('public')->exists($oldPath), 'Foto lama harus ada sebelum update');

        $newFile = UploadedFile::fake()->image('new.jpg');
        $updated = $this->siswaService->update($siswa->id, ['nama' => 'Updated Name'], $newFile);

        $this->assertEquals('Updated Name', $updated->nama);
        // assertMissing jadi assertFalse(exists())
        $this->assertFalse(Storage::disk('public')->exists($oldPath), 'Foto lama harus sudah terhapus');
        $this->assertTrue(
            Storage::disk('public')->exists('foto-siswa/' . $newFile->hashName()),
            'Foto baru harus ada'
        );
    }

    public function test_it_can_delete_siswa_and_foto(): void
    {
        $file = UploadedFile::fake()->image('delete.jpg');
        $siswa = $this->siswaService->create([
            'nis' => '333',
            'nama' => 'Delete Me',
            'kelas_id' => Kelas::factory()->create()->id,
        ], $file);

        $path = $siswa->foto;
        $this->siswaService->delete($siswa->id);

        $this->assertDatabaseMissing('siswa', ['id' => $siswa->id]);
        $this->assertFalse(Storage::disk('public')->exists($path), 'Foto harus terhapus saat siswa dihapus');
    }
}
