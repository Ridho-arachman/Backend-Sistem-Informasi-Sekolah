<?php

namespace App\Services;

use App\Models\Guru;
use Illuminate\Database\Eloquent\Collection;

class GuruService
{
    public function getAll(): Collection
    {
        return Guru::with('user')->latest()->get();
    }

    public function create(array $data): Guru
    {
        return Guru::create($data);
    }

    public function findById(int $id): Guru
    {
        return Guru::with('user')->findOrFail($id);
    }

    public function update(int $id, array $data): Guru
    {
        $guru = $this->findById($id);
        $guru->update($data);
        return $guru->fresh('user');
    }

    public function delete(int $id): void
    {
        $guru = $this->findById($id);
        $guru->delete();
    }
}
