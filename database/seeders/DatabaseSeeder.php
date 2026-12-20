<?php

namespace Database\\Seeders;

use App\\Models\\Dokter;
use App\\Models\\JadwalDokter;
use App\\Models\\Pasien;
use App\\Models\\Poli;
use App\\Models\\User;
use Illuminate\\Database\\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@klinikq.test'],
            ['name' => 'Administrator KlinikQ', 'password' => 'password', 'role' => 'admin']
        );

        $user = User::firstOrCreate(
            ['email' => 'pasien@klinikq.test'],
            ['name' => 'Pasien Demo', 'password' => 'password', 'role' => 'pasien']
        );

        Pasien::firstOrCreate(
            ['user_id' => $user->id],
            ['nik' => '3276010101990001', 'tanggal_lahir' => '1999-01-01', 'jenis_kelamin' => 'L', 'alamat' => 'Bogor', 'no_telepon' => '081234567890']
        );

        $poliUmum = Poli::firstOrCreate(['nama' => 'Poli Umum'], ['deskripsi' => 'Pemeriksaan kesehatan umum']);
        $poliGigi = Poli::firstOrCreate(['nama' => 'Poli Gigi'], ['deskripsi' => 'Pemeriksaan kesehatan gigi']);

        foreach ([[$poliUmum, 'dr. Andi Pratama', 'Dokter Umum'], [$poliGigi, 'drg. Sinta', 'Dokter Gigi']] as [$poli, $nama, $spesialisasi]) {
            $dokter = Dokter::firstOrCreate(
                ['poli_id' => $poli->id, 'nama' => $nama],
                ['spesialisasi' => $spesialisasi, 'aktif' => true]
            );

            foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $hari) {
                JadwalDokter::firstOrCreate(
                    ['dokter_id' => $dokter->id, 'hari' => $hari, 'jam_mulai' => '08:00:00'],
                    ['poli_id' => $poli->id, 'jam_selesai' => '12:00:00', 'kuota' => 10, 'aktif' => true]
                );
            }
        }
    }
}
