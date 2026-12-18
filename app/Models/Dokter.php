<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Dokter extends Model { protected $fillable=['poli_id','nama','spesialisasi','no_telepon','aktif']; protected $casts=['aktif'=>'boolean']; public function poli(){return $this->belongsTo(Poli::class);} public function jadwals(){return $this->hasMany(JadwalDokter::class);} }
