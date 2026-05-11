<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GuruResource;
use App\Services\GuruService;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function __construct(
        protected GuruService $guruService
    ) {}

    public function index()
    {
        $guru = $this->guruService->getAll();
        return GuruResource::collection($guru);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip'      => 'required|unique:guru,nip',
            'nama'     => 'required|string',
            'mapel'    => 'nullable|string',
            'telepon'  => 'nullable|string',
            'user_id'  => 'nullable|exists:users,id',
        ]);

        $guru = $this->guruService->create($validated);

        return new GuruResource($guru);
    }

    public function show(int $id)
    {
        $guru = $this->guruService->findById($id);
        return new GuruResource($guru);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'nip'      => 'required|unique:guru,nip,' . $id,
            'nama'     => 'required|string',
            'mapel'    => 'nullable|string',
            'telepon'  => 'nullable|string',
            'user_id'  => 'nullable|exists:users,id',
        ]);

        $guru = $this->guruService->update($id, $validated);

        return new GuruResource($guru);
    }

    public function destroy(int $id)
    {
        $this->guruService->delete($id);
        return response()->json(['message' => 'Guru berhasil dihapus']);
    }
}
