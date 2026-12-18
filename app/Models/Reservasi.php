<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Reservasi extends Model { protected $fillable=['pasien_id','jadwal_dokter_id','tanggal_kunjungan','keluhan','surat_rujukan','status','nomor_reservasi']; protected $casts=['tanggal_kunjungan'=>'date']; public function pasien(){return $this->belongsTo(Pasien::class);} public function jadwal(){return $this->belongsTo(JadwalDokter::class,'jadwal_dokter_id');} }
