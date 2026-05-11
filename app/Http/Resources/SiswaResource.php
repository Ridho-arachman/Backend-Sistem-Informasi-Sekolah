<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SiswaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'nis'      => $this->nis,
            'nama'     => $this->nama,
            'kelas'    => $this->kelas?->nama,
            'alamat'   => $this->alamat,
            'foto_url' => $this->foto ? asset('storage/' . $this->foto) : null,
        ];
    }
}
