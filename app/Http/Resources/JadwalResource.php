<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JadwalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'hari' => $this->hari,
            'kelas' => $this->kelas->kd_kelas,
            'guru' => $this->guru->nama,
            'mapel' => $this->mapel->nm_mapel,
            'sks' => $this->mapel->sks,
            'jam_masuk' => $this->jam_masuk,
            'jam_keluar' => $this->jam_keluar,
        ];
    }
}
