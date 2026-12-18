<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Poli extends Model { protected $fillable=['nama','deskripsi']; public function dokters(){return $this->hasMany(Dokter::class);} public function jadwals(){return $this->hasMany(JadwalDokter::class);} }
