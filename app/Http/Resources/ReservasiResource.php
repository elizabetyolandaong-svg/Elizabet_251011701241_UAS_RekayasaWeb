<?php
namespace App\Http\Resources;
use Illuminate\Http\Request; use Illuminate\Http\Resources\Json\JsonResource;
class ReservasiResource extends JsonResource { public function toArray(Request $request): array { return ['id'=>$this->id,'nomor_reservasi'=>$this->nomor_reservasi,'tanggal_kunjungan'=>$this->tanggal_kunjungan?->format('Y-m-d'),'status'=>$this->status,'keluhan'=>$this->keluhan,'pasien'=>$this->whenLoaded('pasien',fn()=>['nama'=>$this->pasien->user->name ?? null]),'jadwal'=>$this->whenLoaded('jadwal',fn()=>['dokter'=>$this->jadwal->dokter->nama ?? null,'poli'=>$this->jadwal->poli->nama ?? null,'jam_mulai'=>$this->jadwal->jam_mulai])]; } }
