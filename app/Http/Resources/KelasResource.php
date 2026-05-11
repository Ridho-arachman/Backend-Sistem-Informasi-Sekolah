<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KelasResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'nama'      => $this->nama,
            'wali_kelas' => $this->waliKelas ? [
                'id'   => $this->waliKelas->id,
                'nama' => $this->waliKelas->nama,
            ] : null,
            'jumlah_siswa' => $this->siswa->count(),
            'siswa'     => SiswaResource::collection($this->whenLoaded('siswa')),
        ];
    }
}
