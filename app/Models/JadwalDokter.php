<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class JadwalDokter extends Model { protected $fillable=['dokter_id','poli_id','hari','jam_mulai','jam_selesai','kuota','aktif']; protected $casts=['aktif'=>'boolean']; public function dokter(){return $this->belongsTo(Dokter::class);} public function poli(){return $this->belongsTo(Poli::class);} public function reservasis(){return $this->hasMany(Reservasi::class,'jadwal_dokter_id');} }
