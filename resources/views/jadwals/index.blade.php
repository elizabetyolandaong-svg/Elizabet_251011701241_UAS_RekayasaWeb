@extends('layouts.app')
@section('content')
<div class="container"><h1>Jadwal Dokter</h1><a href="{{ route('jadwals.create') }}">Tambah Jadwal</a>
@if(session('success'))<p>{{ session('success') }}</p>@endif
<table><thead><tr><th>Dokter</th><th>Poli</th><th>Hari</th><th>Jam</th><th>Kuota</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($jadwals as $j)<tr><td>{{ $j->dokter->nama }}</td><td>{{ $j->poli->nama }}</td><td>{{ $j->hari }}</td><td>{{ substr($j->jam_mulai,0,5) }}-{{ substr($j->jam_selesai,0,5) }}</td><td>{{ $j->kuota }}</td><td>{{ $j->aktif?'Aktif':'Nonaktif' }}</td><td><a href="{{ route('jadwals.edit',$j) }}">Edit</a><form method="POST" action="{{ route('jadwals.destroy',$j) }}" style="display:inline">@csrf @method('DELETE')<button onclick="return confirm('Hapus jadwal?')">Hapus</button></form></td></tr>@empty<tr><td colspan="7">Belum ada jadwal.</td></tr>@endforelse
</tbody></table>{{ $jadwals->links() }}</div>
@endsection
