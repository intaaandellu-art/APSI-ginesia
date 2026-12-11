<?php
namespace App\Http\Controllers;
use App\Models\User; use Illuminate\Http\Request; use Illuminate\Support\Facades\{Auth,Hash};
class AuthController extends Controller {
  function loginForm(){ return view('auth.login'); }
  function login(Request $r){
    $c = $r->validate(['email'=>'required|email','password'=>'required']);
    if (!Auth::attempt($c)) return back()->withInput()->withErrors(['email'=>'Nama pengguna atau kata sandi tidak sesuai.']);
    $r->session()->regenerate(); return redirect()->route('beranda');
  }
  function registerForm(){ return view('auth.register'); }
  function register(Request $r){
    $d = $r->validate(['name'=>'required|max:255','email'=>'required|email|max:100|unique:pengguna,email','password'=>'required|min:8|confirmed']);
    $u = User::create(['nama'=>$d['name'],'email'=>$d['email'],'kata_sandi'=>Hash::make($d['password']),'peran'=>'pelanggan']);
    Auth::login($u); return redirect()->route('beranda');
  }
  function logout(Request $r){ Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken(); return redirect('/masuk'); }
}
