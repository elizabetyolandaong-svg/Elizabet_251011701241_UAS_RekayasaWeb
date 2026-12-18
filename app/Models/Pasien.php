<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pasien extends Model { protected $fillable=['user_id','nik','tanggal_lahir','jenis_kelamin','alamat','no_telepon']; protected $casts=['tanggal_lahir'=>'date']; public function user(){return $this->belongsTo(User::class);} public function reservasis(){return $this->hasMany(Reservasi::class);} }
