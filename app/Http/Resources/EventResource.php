<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $terpakai = (int) $this->resource->getAttribute('terpakai');

        return [
            'id'              => $this->id,
            'nama_event'      => $this->nama_event,
            'slug'            => $this->slug,
            'deskripsi'       => $this->deskripsi,
            'kategori'        => $this->whenLoaded('kategoriEvent', fn () => [
                'id'            => $this->kategoriEvent->id,
                'nama_kategori' => $this->kategoriEvent->nama_kategori,
            ]),
            'tanggal_mulai'   => Carbon::parse($this->tanggal_mulai)->format('Y-m-d H:i:s'),
            'tanggal_selesai' => Carbon::parse($this->tanggal_selesai)->format('Y-m-d H:i:s'),
            'lokasi'          => $this->lokasi,
            'kuota'           => (int) $this->kuota,
            'harga_tiket'     => (int) $this->harga_tiket,
            'status'          => $this->status,
            'sisa_kuota'      => max(0, (int) $this->kuota - $terpakai),
        ];
    }
}