<?php
namespace App\Http\Controllers;
use App\Models\{JadwalDokter,Dokter,Poli};
use Illuminate\Http\Request;
class JadwalDokterController extends Controller
{
 public function index(){ $jadwals=JadwalDokter::with(['dokter','poli'])->latest()->paginate(10); return view('jadwals.index',compact('jadwals')); }
 public function create(){ return view('jadwals.form',['jadwal'=>new JadwalDokter,'dokters'=>Dokter::where('aktif',true)->orderBy('nama')->get(),'polis'=>Poli::orderBy('nama')->get()]); }
 public function store(Request $r){ $d=$this->validateData($r); JadwalDokter::create($d); return redirect()->route('jadwals.index')->with('success','Jadwal berhasil ditambahkan.'); }
 public function edit(JadwalDokter $jadwal){ return view('jadwals.form',['jadwal'=>$jadwal,'dokters'=>Dokter::where('aktif',true)->orderBy('nama')->get(),'polis'=>Poli::orderBy('nama')->get()]); }
 public function update(Request $r,JadwalDokter $jadwal){ $jadwal->update($this->validateData($r)); return redirect()->route('jadwals.index')->with('success','Jadwal berhasil diperbarui.'); }
 public function destroy(JadwalDokter $jadwal){ abort_if($jadwal->reservasis()->exists(),422,'Jadwal sudah memiliki reservasi.'); $jadwal->delete(); return back()->with('success','Jadwal dihapus.'); }
 private function validateData(Request $r): array { return $r->validate(['dokter_id'=>'required|exists:dokters,id','poli_id'=>'required|exists:polis,id','hari'=>'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu','jam_mulai'=>'required|date_format:H:i','jam_selesai'=>'required|date_format:H:i|after:jam_mulai','kuota'=>'required|integer|min:1|max:500','aktif'=>'nullable|boolean']); }
}
