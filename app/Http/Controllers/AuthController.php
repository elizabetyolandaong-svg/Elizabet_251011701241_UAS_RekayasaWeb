<?php
namespace App\Http\Controllers;
use App\Models\{User,Pasien}; use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth;
class AuthController extends Controller {
 public function showLogin(){return view('auth.login');}
 public function login(Request $r){$credentials=$r->validate(['email'=>'required|email','password'=>'required']); if(!Auth::attempt($credentials)){return back()->withErrors(['email'=>'Email atau password salah.'])->onlyInput('email');} $r->session()->regenerate(); return redirect()->intended(route('dashboard'));}
 public function showRegister(){return view('auth.register');}
 public function register(Request $r){$data=$r->validate(['name'=>'required|string|max:100','email'=>'required|email|unique:users,email','password'=>'required|string|min:8|confirmed','nik'=>'required|string|size:16|unique:pasiens,nik','no_telepon'=>'nullable|string|max:20']); $user=User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>$data['password'],'role'=>'pasien']); Pasien::create(['user_id'=>$user->id,'nik'=>$data['nik'],'no_telepon'=>$data['no_telepon']??null]); Auth::login($user); $r->session()->regenerate(); return redirect()->route('dashboard');}
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('login');}
}
