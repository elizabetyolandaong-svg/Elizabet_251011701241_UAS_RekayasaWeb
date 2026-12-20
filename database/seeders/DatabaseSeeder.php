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
        // Membuat akun admin
        User::firstOrCreate(
            ['email' => 'admin@klinikq.test'],
            [
                'name' => 'Administrator KlinikQ',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        // Membuat akun pasien demo
        $user = User::firstOrCreate(
            ['email' => 'pasien@klinikq.test'],
            [
                'name' => 'Pasien Demo',
                'password' => 'password',
                'role' => 'pasien',
            ]
        );

        // Membuat data pasien
        Pasien::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nik' => '3276010101990001',
                'tanggal_lahir' => '1999-01-01',
                'jenis_kelamin' => 'L',
                'alamat' => 'Bogor',
                'no_telepon' => '081234567890',
            ]
        );

        // Membuat data poli
        $poliUmum = Poli::firstOrCreate(
            ['nama' => 'Poli Umum'],
            ['deskripsi' => 'Pemeriksaan kesehatan umum']
        );

        $poliGigi = Poli::firstOrCreate(
            ['nama' => 'Poli Gigi'],
            ['deskripsi' => 'Pemeriksaan kesehatan gigi']
        );

        // Membuat dokter dan jadwal praktik
        $dokterData = [
            [$poliUmum, 'dr. Andi Pratama', 'Dokter Umum'],
            [$poliGigi, 'drg. Sinta', 'Dokter Gigi'],
        ];

        foreach ($dokterData as [$poli, $nama, $spesialisasi]) {
            $dokter = Dokter::firstOrCreate(
                [
                    'poli_id' => $poli->id,
                    'nama' => $nama,
                ],
                [
                    'spesialisasi' => $spesialisasi,
                    'aktif' => true,
                ]
            );

            foreach ([
                'Senin',
                'Selasa',
                'Rabu',
                'Kamis',
                'Jumat',
            ] as $hari) {
                JadwalDokter::firstOrCreate(
                    [
                        'dokter_id' => $dokter->id,
                        'hari' => $hari,
                    ],
                    [
                        'poli_id' => $poli->id,
                        'jam_mulai' => '08:00',
                        'jam_selesai' => '12:00',
                        'kuota' => 10,
                        'aktif' => true,
                    ]
                );
            }
        }
    }
}
