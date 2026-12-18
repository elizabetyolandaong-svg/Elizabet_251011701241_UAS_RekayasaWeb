<?php
namespace Tests\Feature;
use Tests\TestCase; use Illuminate\Foundation\Testing\RefreshDatabase; use App\Models\{User,Poli,Dokter,JadwalDokter,Pasien};
class KlinikQTest extends TestCase { use RefreshDatabase;
 private function pasien(){ $u=User::create(['name'=>'Pasien Test','email'=>'p@test.test','password'=>'password','role'=>'pasien']);$p=Pasien::create(['user_id'=>$u->id,'nik'=>'1234567890123456']);return [$u,$p]; }
 public function test_user_can_login(): void { [$u]=$this->pasien();$this->post('/login',['email'=>$u->email,'password'=>'password'])->assertRedirect('/dashboard');$this->assertAuthenticatedAs($u); }
 public function test_patient_cannot_access_admin_poli(): void { [$u]=$this->pasien();$this->actingAs($u)->get('/polis')->assertForbidden(); }
 public function test_admin_can_create_poli(): void { $u=User::create(['name'=>'Admin','email'=>'a@test.test','password'=>'password','role'=>'admin']);$this->actingAs($u)->post('/polis',['nama'=>'Poli Anak','deskripsi'=>'Anak'])->assertRedirect('/polis');$this->assertDatabaseHas('polis',['nama'=>'Poli Anak']); }
 public function test_api_requires_token(): void { $this->getJson('/api/v1/reservasis')->assertUnauthorized(); }
 public function test_slot_unique_for_same_date(): void { [$u,$p]=$this->pasien();$poli=Poli::create(['nama'=>'Umum']);$dok=Dokter::create(['poli_id'=>$poli->id,'nama'=>'dr. Test']);$jad=JadwalDokter::create(['dokter_id'=>$dok->id,'poli_id'=>$poli->id,'hari'=>'Senin','jam_mulai'=>'08:00','jam_selesai'=>'10:00','kuota'=>5]);\App\Models\Reservasi::create(['pasien_id'=>$p->id,'jadwal_dokter_id'=>$jad->id,'tanggal_kunjungan'=>'2027-01-04','keluhan'=>'Demam','status'=>'menunggu','nomor_reservasi'=>'KQ-TEST-0001']);$this->expectException(\Illuminate\Database\QueryException::class);\App\Models\Reservasi::create(['pasien_id'=>$p->id,'jadwal_dokter_id'=>$jad->id,'tanggal_kunjungan'=>'2027-01-04','keluhan'=>'Batuk','status'=>'menunggu','nomor_reservasi'=>'KQ-TEST-0002']); }
}
