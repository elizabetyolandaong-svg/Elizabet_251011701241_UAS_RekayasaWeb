<?php
namespace App\Http\Controllers;
use App\Models\Pasien;
use Illuminate\Http\Request;
class PasienController extends Controller
{
 public function index(Request $r){ $pasiens=Pasien::with('user')->when($r->q,fn($q)=>$q->where('nik','like','%'.$r->q.'%')->orWhereHas('user',fn($u)=>$u->where('name','like','%'.$r->q.'%')))->latest()->paginate(10)->withQueryString(); return view('pasiens.index',compact('pasiens')); }
 public function show(Pasien $pasien){ return view('pasiens.show',compact('pasien')); }
}
