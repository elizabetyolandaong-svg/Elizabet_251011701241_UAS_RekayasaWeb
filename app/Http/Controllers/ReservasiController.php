<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\JadwalDokter;
use App\Http\Requests\StoreReservasiRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Filesystem\FilesystemAdapter;
use Carbon\Carbon;

class ReservasiController extends Controller
{
    /**
     * Menampilkan daftar reservasi.
     * Pasien hanya dapat melihat reservasi miliknya.
     */
    public function index(Request $r)
    {
        $q = Reservasi::with([
            'pasien.user',
            'jadwal.dokter',
            'jadwal.poli'
        ])->latest();

        if ($r->user()->role === 'pasien') {
            $q->where(
                'pasien_id',
                $r->user()->pasien?->id ?? 0
            );
        }

        $reservasis = $q->paginate(10)->withQueryString();

        return view('reservasis.index', compact('reservasis'));
    }

    /**
     * Menampilkan formulir reservasi.
     */
    public function create()
    {
        $jadwals = JadwalDokter::with(['dokter', 'poli'])
            ->where('aktif', true)
            ->get();

        return view('reservasis.create', compact('jadwals'));
    }

    /**
     * Menyimpan reservasi baru.
     */
    public function store(StoreReservasiRequest $r)
    {
        $pasien = $r->user()->pasien;

        abort_unless(
            $pasien,
            403,
            'Profil pasien tidak ditemukan.'
        );

        $data = $r->validated();

        // Upload surat rujukan ke penyimpanan privat.
        $path = $r->file('surat_rujukan')
            ?->store('surat-rujukan', 'local');

        try {
            $reservasi = DB::transaction(function () use (
                $data,
                $pasien,
                $path
            ) {
                // Mengunci jadwal untuk mencegah
                // penggunaan kuota terakhir secara bersamaan.
                $jadwal = JadwalDokter::whereKey(
                    $data['jadwal_dokter_id']
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                // Memastikan jadwal aktif.
                if (!$jadwal->aktif) {
                    throw ValidationException::withMessages([
                        'jadwal_dokter_id' =>
                            'Jadwal dokter tidak aktif.'
                    ]);
                }

                // Mengambil tanggal kunjungan.
                $tanggal = Carbon::parse(
                    $data['tanggal_kunjungan']
                );

                // Konversi nama hari ke bahasa Indonesia.
                $mapHari = [
                    'Monday' => 'Senin',
                    'Tuesday' => 'Selasa',
                    'Wednesday' => 'Rabu',
                    'Thursday' => 'Kamis',
                    'Friday' => 'Jumat',
                    'Saturday' => 'Sabtu',
                    'Sunday' => 'Minggu'
                ];

                $hariKunjungan = $mapHari[
                    $tanggal->format('l')
                ] ?? '';

                // Validasi hari praktik dokter.
                if ($jadwal->hari !== $hariKunjungan) {
                    throw ValidationException::withMessages([
                        'tanggal_kunjungan' =>
                            'Dokter tidak praktik pada tanggal tersebut.'
                    ]);
                }

                // Mencegah pasien booking jadwal yang sama
                // lebih dari satu kali pada tanggal yang sama.
                // Reservasi batal tidak dihitung sebagai duplikat.
                $bookingDuplikat = Reservasi::where(
                    'pasien_id',
                    $pasien->id
                )
                    ->where('jadwal_dokter_id', $jadwal->id)
                    ->whereDate(
                        'tanggal_kunjungan',
                        $data['tanggal_kunjungan']
                    )
                    ->whereIn('status', [
                        'menunggu',
                        'dikonfirmasi',
                        'selesai'
                    ])
                    ->exists();

                if ($bookingDuplikat) {
                    throw ValidationException::withMessages([
                        'tanggal_kunjungan' =>
                            'Anda sudah memiliki reservasi pada jadwal dan tanggal tersebut.'
                    ]);
                }

                // Menghitung reservasi aktif berdasarkan
                // jadwal dan tanggal yang dipilih.
                $jumlahTerisi = Reservasi::where(
                    'jadwal_dokter_id',
                    $jadwal->id
                )
                    ->whereDate(
                        'tanggal_kunjungan',
                        $data['tanggal_kunjungan']
                    )
                    ->whereIn('status', [
                        'menunggu',
                        'dikonfirmasi'
                    ])
                    ->count();

                // Validasi kuota.
                if ($jumlahTerisi >= $jadwal->kuota) {
                    throw ValidationException::withMessages([
                        'tanggal_kunjungan' =>
                            'Maaf, kuota dokter pada tanggal tersebut sudah penuh.'
                    ]);
                }

                // Membuat nomor reservasi.
                $nomorReservasi = 'KQ-' .
                    now()->format('Ymd') . '-' .
                    Str::upper(Str::random(6));

                return Reservasi::create([
                    'pasien_id' => $pasien->id,
                    'jadwal_dokter_id' => $jadwal->id,
                    'tanggal_kunjungan' => $data['tanggal_kunjungan'],
                    'keluhan' => $data['keluhan'],
                    'surat_rujukan' => $path,
                    'status' => 'menunggu',
                    'nomor_reservasi' => $nomorReservasi
                ]);

            }, 3);

        } catch (\Throwable $e) {

            // Menghapus file jika transaksi gagal.
            if ($path) {
                Storage::disk('local')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('reservasis.index')
            ->with(
                'success',
                'Reservasi berhasil dibuat dengan nomor ' .
                $reservasi->nomor_reservasi
            );
    }

    /**
     * Mengunduh surat rujukan.
     */
    public function download(Request $r, Reservasi $reservasi)
    {
        // Hanya admin atau pemilik reservasi yang boleh mengakses.
        abort_unless(
            $r->user()->role === 'admin' ||
            $reservasi->pasien_id === $r->user()->pasien?->id,
            403
        );

        abort_unless(
            $reservasi->surat_rujukan,
            404
        );

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        return $disk->download(
            $reservasi->surat_rujukan
        );
    }

    /**
     * Memperbarui status reservasi oleh admin.
     */
    public function updateStatus(
        Request $r,
        Reservasi $reservasi
    ) {
        // Hanya admin yang boleh mengubah status.
        abort_unless(
            $r->user()->role === 'admin',
            403
        );

        $d = $r->validate([
            'status' => 'required|in:dikonfirmasi,selesai,batal'
        ]);

        // Alur perubahan status.
        $allowed = [
            'menunggu' => [
                'dikonfirmasi',
                'batal'
            ],
            'dikonfirmasi' => [
                'selesai',
                'batal'
            ]
        ];

        abort_unless(
            in_array(
                $d['status'],
                $allowed[$reservasi->status] ?? [],
                true
            ),
            422,
            'Perubahan status tidak sesuai alur.'
        );

        $reservasi->update([
            'status' => $d['status']
        ]);

        return back()->with(
            'success',
            'Status reservasi berhasil diperbarui.'
        );
    }

    /**
     * Membatalkan reservasi.
     */
    public function cancel(Request $r, Reservasi $reservasi)
    {
        // Admin atau pasien pemilik reservasi.
        abort_unless(
            $r->user()->role === 'admin' ||
            $reservasi->pasien_id === $r->user()->pasien?->id,
            403
        );

        // Reservasi yang sudah selesai atau batal
        // tidak dapat dibatalkan kembali.
        abort_unless(
            in_array(
                $reservasi->status,
                ['menunggu', 'dikonfirmasi'],
                true
            ),
            422,
            'Reservasi tidak dapat dibatalkan.'
        );

        $reservasi->update([
            'status' => 'batal'
        ]);

        return back()->with(
            'success',
            'Reservasi berhasil dibatalkan.'
        );
    }
}
