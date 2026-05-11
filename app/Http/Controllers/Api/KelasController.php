<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KelasResource;
use App\Services\KelasService;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function __construct(
        protected KelasService $kelasService
    ) {}

    public function index()
    {
        $kelas = $this->kelasService->getAll();
        return KelasResource::collection($kelas);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'          => 'required|string',
            'wali_kelas_id' => 'nullable|exists:guru,id|unique:kelas,wali_kelas_id', // opsional unique
        ]);

        $kelas = $this->kelasService->create($validated);

        return new KelasResource($kelas);
    }

    public function show(int $id)
    {
        $kelas = $this->kelasService->findById($id);
        return new KelasResource($kelas);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'nama'          => 'required|string',
            'wali_kelas_id' => 'nullable|exists:guru,id|unique:kelas,wali_kelas_id,' . $id,
        ]);

        $kelas = $this->kelasService->update($id, $validated);

        return new KelasResource($kelas);
    }

    public function destroy(int $id)
    {
        $this->kelasService->delete($id);
        return response()->json(['message' => 'Kelas berhasil dihapus']);
    }
}
