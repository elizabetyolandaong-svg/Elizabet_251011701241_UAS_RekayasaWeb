<?php
namespace App\Http\Controllers;
use App\Models\{Poli,Dokter,JadwalDokter,Reservasi}; use Illuminate\Support\Facades\Auth;
class DashboardController extends Controller { public function index(){ $user=Auth::user(); $query=Reservasi::with(['pasien.user','jadwal.dokter','jadwal.poli'])->latest(); if($user->role==='pasien'){$query->where('pasien_id',$user->pasien?->id ?? 0);} return view('dashboard.index',['polis'=>Poli::count(),'dokters'=>Dokter::count(),'jadwals'=>JadwalDokter::where('aktif',true)->count(),'reservasis'=>$query->take(8)->get()]); } }
