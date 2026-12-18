
@extends('layouts.app')

@section('content')

<div class="card">
    <h2>Buat Reservasi</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          enctype="multipart/form-data"
          action="{{ route('reservasis.store') }}">

        @csrf

        <label for="jadwal_dokter_id">Jadwal Dokter</label>

        <select name="jadwal_dokter_id"
                id="jadwal_dokter_id"
                required>

            <option value="">-- Pilih jadwal dokter --</option>

            @foreach($jadwals as $j)
                <option
                    value="{{ $j->id }}"
                    data-hari="{{ strtolower($j->hari) }}"
                    data-kuota="{{ $j->kuota }}"
                    {{ old('jadwal_dokter_id') == $j->id ? 'selected' : '' }}
                >
                    {{ $j->poli->nama }}
                    — {{ $j->dokter->nama }}
                    — {{ $j->hari }}
                    ({{ $j->jam_mulai }} - {{ $j->jam_selesai }})
                    — Kuota {{ $j->kuota }}
                </option>
            @endforeach

        </select>

        <div id="info-jadwal"
             style="margin:8px 0 15px;color:#64748b;font-size:14px;">
            Silakan pilih jadwal dokter terlebih dahulu.
        </div>

        <label for="tanggal_kunjungan">Tanggal Kunjungan</label>

        <input
            type="date"
            name="tanggal_kunjungan"
            id="tanggal_kunjungan"
            min="{{ now()->toDateString() }}"
            value="{{ old('tanggal_kunjungan') }}"
            required
        >

        <div id="info-tanggal"
             style="margin:8px 0 15px;font-size:14px;">
            Pilih tanggal sesuai hari praktik dokter.
        </div>

        <label for="keluhan">Keluhan</label>

        <textarea
            name="keluhan"
            id="keluhan"
            required
        >{{ old('keluhan') }}</textarea>

        <label for="surat_rujukan">
            Surat Rujukan (PDF/JPG, maks. 2 MB)
        </label>

        <input
            type="file"
            name="surat_rujukan"
            id="surat_rujukan"
            accept=".pdf,.jpg,.jpeg"
        >

        <button type="submit" id="btn-submit">
            Kirim Reservasi
        </button>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const jadwalSelect = document.getElementById('jadwal_dokter_id');
    const tanggalInput = document.getElementById('tanggal_kunjungan');
    const infoJadwal = document.getElementById('info-jadwal');
    const infoTanggal = document.getElementById('info-tanggal');
    const submitButton = document.getElementById('btn-submit');

    const namaHari = [
        'minggu',
        'senin',
        'selasa',
        'rabu',
        'kamis',
        'jumat',
        'sabtu'
    ];

    function validasiTanggal() {

        const selectedOption =
            jadwalSelect.options[jadwalSelect.selectedIndex];

        const hariPraktik = selectedOption.dataset.hari;

        if (!jadwalSelect.value || !hariPraktik) {

            infoTanggal.textContent =
                'Pilih jadwal dokter terlebih dahulu.';

            infoTanggal.style.color = '#64748b';
            submitButton.disabled = true;

            return false;
        }

        if (!tanggalInput.value) {

            infoTanggal.textContent =
                'Silakan pilih tanggal kunjungan.';

            infoTanggal.style.color = '#64748b';
            submitButton.disabled = true;

            return false;
        }

        const tanggal = new Date(
            tanggalInput.value + 'T00:00:00'
        );

        const hariDipilih = namaHari[tanggal.getDay()];

        if (hariDipilih !== hariPraktik) {

            infoTanggal.textContent =
                'Tanggal tidak sesuai hari praktik dokter. ' +
                'Dokter hanya praktik pada hari ' +
                selectedOption.dataset.hari + '.';

            infoTanggal.style.color = '#dc2626';

            submitButton.disabled = true;

            return false;
        }

        infoTanggal.textContent =
            'Tanggal sesuai dengan hari praktik dokter.';

        infoTanggal.style.color = '#16a34a';

        submitButton.disabled = false;

        return true;
    }

    function updateJadwal() {

        const selectedOption =
            jadwalSelect.options[jadwalSelect.selectedIndex];

        if (!jadwalSelect.value) {

            infoJadwal.textContent =
                'Silakan pilih jadwal dokter terlebih dahulu.';

            tanggalInput.value = '';

            validasiTanggal();

            return;
        }

        const hari = selectedOption.dataset.hari;
        const kuota = selectedOption.dataset.kuota;

        infoJadwal.textContent =
            'Hari praktik: ' + hari +
            ' | Kuota maksimal: ' + kuota + ' pasien';

        infoJadwal.style.color = '#2563eb';

        tanggalInput.value = '';

        validasiTanggal();
    }

    jadwalSelect.addEventListener('change', updateJadwal);

    tanggalInput.addEventListener('change', validasiTanggal);

    updateJadwal();

});
</script>

@endsection
