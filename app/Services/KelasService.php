<?php

namespace App\Services;

use App\Models\Kelas;
use Illuminate\Database\Eloquent\Collection;

class KelasService
{
    public function getAll(): Collection
    {
        return Kelas::with(['waliKelas', 'siswa'])->latest()->get();
    }

    public function create(array $data): Kelas
    {
        return Kelas::create($data);
    }

    public function findById(int $id): Kelas
    {
        return Kelas::with(['waliKelas', 'siswa'])->findOrFail($id);
    }

    public function update(int $id, array $data): Kelas
    {
        $kelas = $this->findById($id);
        $kelas->update($data);
        return $kelas->fresh(['waliKelas', 'siswa']);
    }

    public function delete(int $id): void
    {
        $kelas = $this->findById($id);
        $kelas->delete();
    }
}
