<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SiswaResource;
use App\Services\SiswaService;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function __construct(
        protected SiswaService $siswaService
    ) {}

    public function index()
    {
        $siswa = $this->siswaService->getAll();
        return SiswaResource::collection($siswa);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis'      => 'required|unique:siswa,nis',
            'nama'     => 'required|string',
            'kelas_id' => 'required|exists:kelas,id',
            'alamat'   => 'nullable|string',
            'foto'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $siswa = $this->siswaService->create($validated, $request->file('foto'));

        return new SiswaResource($siswa->load('kelas'));
    }

    public function show(int $id)
    {
        $siswa = $this->siswaService->findById($id);
        return new SiswaResource($siswa);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'nis'      => 'required|unique:siswa,nis,' . $id,
            'nama'     => 'required|string',
            'kelas_id' => 'required|exists:kelas,id',
            'alamat'   => 'nullable|string',
            'foto'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $siswa = $this->siswaService->update($id, $validated, $request->file('foto'));

        return new SiswaResource($siswa);
    }

    public function destroy(int $id)
    {
        $this->siswaService->delete($id);
        return response()->json(['message' => 'Siswa berhasil dihapus']);
    }
}
