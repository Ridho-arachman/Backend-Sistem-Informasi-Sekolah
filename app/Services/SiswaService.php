<?php

namespace App\Services;

use App\Models\Siswa;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Collection;

class SiswaService
{
    /**
     * Ambil semua siswa beserta relasi kelas.
     */
    public function getAll(): Collection
    {
        return Siswa::with('kelas')->latest()->get();
    }

    /**
     * Simpan data siswa baru.
     */
    public function create(array $data, ?UploadedFile $foto = null): Siswa
    {
        if ($foto) {
            $data['foto'] = $foto->store('foto-siswa', 'public');
        }

        return Siswa::create($data);
    }

    /**
     * Cari siswa berdasarkan ID (otomatis 404 kalau tidak ada).
     */
    public function findById(int $id): Siswa
    {
        return Siswa::with('kelas')->findOrFail($id);
    }

    /**
     * Update data siswa.
     */
    public function update(int $id, array $data, ?UploadedFile $foto = null): Siswa
    {
        $siswa = $this->findById($id);

        if ($foto) {
            // Hapus foto lama kalau ada
            if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $data['foto'] = $foto->store('foto-siswa', 'public');
        }

        $siswa->update($data);

        return $siswa->fresh('kelas');
    }

    /**
     * Hapus siswa (dan foto jika ada).
     */
    public function delete(int $id): void
    {
        $siswa = $this->findById($id);

        if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
            Storage::disk('public')->delete($siswa->foto);
        }

        $siswa->delete();
    }
}
