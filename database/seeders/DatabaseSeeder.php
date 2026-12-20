<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Poli;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Pasien;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Administrator
        $admin = User::create([
            'name' => 'Administrator KlinikQ',
            'email' => 'admin@klinikq.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // Membuat akun Pasien Demo
        $u = User::create([
            'name' => 'Pasien Demo',
            'email' => 'pasien@klinikq.test',
            'password' => 'password',
            'role' => 'pasien',
        ]);

        // Membuat data pasien
        Pasien::create([
            'user_id' => $u->id,
            'nik' => '3276010101990001',
            'tanggal_lahir' => '1999-01-01',
            'jenis_kelamin' => 'L',
            'alamat' => 'Bogor',
            'no_telepon' => '081234567890',
        ]);

        // Membuat data poli
        $p1 = Poli::create([
            'nama' => 'Poli Umum',
            'deskripsi' => 'Pemeriksaan kesehatan umum',
        ]);

        $p2 = Poli::create([
            'nama' => 'Poli Gigi',
            'deskripsi' => 'Pemeriksaan kesehatan gigi',
        ]);

        // Membuat dokter beserta jadwal praktik
        foreach ([
            [$p1, 'dr. Andi Pratama', 'Dokter Umum'],
            [$p2, 'drg. Sinta', 'Dokter Gigi'],
        ] as [$p, $nama, $sp]) {

            $d = Dokter::create([
                'poli_id' => $p->id,
                'nama' => $nama,
                'spesialisasi' => $sp,
                'aktif' => true,
            ]);

            // Membuat jadwal praktik setiap hari kerja
            foreach ([
                'Senin',
                'Selasa',
                'Rabu',
                'Kamis',
                'Jumat',
            ] as $hari) {

                JadwalDokter::create([
                    'dokter_id' => $d->id,
                    'poli_id' => $p->id,
                    'hari' => $hari,
                    'jam_mulai' => '08:00',
                    'jam_selesai' => '12:00',
                    'kuota' => 10,
                    'aktif' => true,
                ]);
            }
        }
    }
}