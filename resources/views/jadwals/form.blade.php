@extends('layouts.app')
@section('content')
<div class="container"><h1>{{ $jadwal->exists?'Edit':'Tambah' }} Jadwal Dokter</h1>
<form method="POST" action="{{ $jadwal->exists?route('jadwals.update',$jadwal):route('jadwals.store') }}">@csrf @if($jadwal->exists)@method('PUT')@endif
<label>Dokter</label><select name="dokter_id" required>@foreach($dokters as $d)<option value="{{ $d->id }}" @selected(old('dokter_id',$jadwal->dokter_id)==$d->id)>{{ $d->nama }}</option>@endforeach</select>
<label>Poli</label><select name="poli_id" required>@foreach($polis as $p)<option value="{{ $p->id }}" @selected(old('poli_id',$jadwal->poli_id)==$p->id)>{{ $p->nama }}</option>@endforeach</select>
<label>Hari</label><select name="hari">@foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h)<option @selected(old('hari',$jadwal->hari)==$h)>{{ $h }}</option>@endforeach</select>
<label>Jam Mulai</label><input type="time" name="jam_mulai" value="{{ old('jam_mulai',$jadwal->jam_mulai?substr($jadwal->jam_mulai,0,5):'08:00') }}" required>
<label>Jam Selesai</label><input type="time" name="jam_selesai" value="{{ old('jam_selesai',$jadwal->jam_selesai?substr($jadwal->jam_selesai,0,5):'12:00') }}" required>
<label>Kuota Harian</label><input type="number" name="kuota" min="1" max="500" value="{{ old('kuota',$jadwal->kuota??10) }}" required>
<label><input type="checkbox" name="aktif" value="1" @checked(old('aktif',$jadwal->aktif??true))> Aktif</label><button type="submit">Simpan</button>
</form>@if($errors->any())<ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif</div>
@endsection
