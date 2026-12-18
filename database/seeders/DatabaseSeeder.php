<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder; use App\Models\{User,Poli,Dokter,JadwalDokter,Pasien};
class DatabaseSeeder extends Seeder { public function run(): void {
 $admin=User::create(['name'=>'Administrator KlinikQ','email'=>'admin@klinikq.test','password'=>'password','role'=>'admin']);
 $u=User::create(['name'=>'Pasien Demo','email'=>'pasien@klinikq.test','password'=>'password','role'=>'pasien']);
 Pasien::create(['user_id'=>$u->id,'nik'=>'3276010101990001','tanggal_lahir'=>'1999-01-01','jenis_kelamin'=>'L','alamat'=>'Bogor','no_telepon'=>'081234567890']);
 $p1=Poli::create(['nama'=>'Poli Umum','deskripsi'=>'Pemeriksaan kesehatan umum']); $p2=Poli::create(['nama'=>'Poli Gigi','deskripsi'=>'Pemeriksaan kesehatan gigi']);
 foreach([[$p1,'dr. Andi Pratama','Dokter Umum'],[$p2,'drg. Sinta','Dokter Gigi']] as [$p,$nama,$sp]) { $d=Dokter::create(['poli_id'=>$p->id,'nama'=>$nama,'spesialisasi'=>$sp,'aktif'=>true]); foreach(['Senin','Selasa','Rabu','Kamis','Jumat'] as $hari) JadwalDokter::create(['dokter_id'=>$d->id,'poli_id'=>$p->id,'hari'=>$hari,'jam_mulai'=>'08:00','jam_selesai'=>'12:00','kuota'=>10,'aktif'=>true]); }
 } }
