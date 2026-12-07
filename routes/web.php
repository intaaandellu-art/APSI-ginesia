<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,HomeController,CustomerController,TechController,AdminController};
Route::redirect('/','/masuk');
Route::middleware('guest')->group(function(){
  Route::get('/masuk',[AuthController::class,'loginForm'])->name('login'); Route::post('/masuk',[AuthController::class,'login']);
  Route::get('/buat-akun',[AuthController::class,'registerForm']); Route::post('/buat-akun',[AuthController::class,'register']);
});
Route::middleware('auth')->group(function(){
  Route::post('/keluar',[AuthController::class,'logout'])->name('logout');
  Route::get('/beranda',HomeController::class)->name('beranda');
  Route::middleware('role:pelanggan')->group(function(){
    Route::get('/daftar-pemasangan',[CustomerController::class,'regForm'])->name('daftar');
    Route::post('/daftar-pemasangan',[CustomerController::class,'regStore']);
    Route::get('/daftar-pemasangan/{reg}/terkirim',[CustomerController::class,'regDone'])->name('daftar.sukses');
    Route::get('/tagihan',[CustomerController::class,'bills'])->name('tagihan');
    Route::post('/tagihan/{invoice}/bayar',[CustomerController::class,'pay'])->name('bayar');
    Route::post('/pembayaran/{payment}/hasil',[CustomerController::class,'payResult'])->name('bayar.hasil');
  });
  Route::middleware('role:teknisi')->prefix('teknisi')->name('teknisi.')->group(function(){
    Route::get('/pemasangan',[TechController::class,'index'])->name('index');
    Route::get('/pemasangan/{reg}/nilai',[TechController::class,'scoreForm'])->name('nilai');
    Route::post('/pemasangan/{reg}/nilai',[TechController::class,'score']);
    Route::get('/pemasangan/{reg}/status',[TechController::class,'status'])->name('status');
    Route::post('/pemasangan/{reg}/status',[TechController::class,'setStatus']);
    Route::get('/pemasangan/{reg}/laporan',[TechController::class,'reportForm'])->name('laporan');
    Route::post('/pemasangan/{reg}/laporan',[TechController::class,'reportSave']);
  });
  Route::middleware('role:admin,superadmin')->prefix('admin')->name('admin.')->group(function(){
    Route::get('/pendaftaran',[AdminController::class,'regs'])->name('regs');
    Route::get('/pendaftaran/{reg}',[AdminController::class,'regShow'])->name('reg');
    Route::post('/pendaftaran/{reg}',[AdminController::class,'regUpdate'])->name('reg.update');
    Route::get('/laporan',[AdminController::class,'reports'])->name('reports');
    Route::get('/kontrak',[AdminController::class,'contracts'])->name('contracts');
    Route::get('/kontrak/{contract}',[AdminController::class,'contract'])->name('contract');
    Route::post('/kontrak/{contract}',[AdminController::class,'decide'])->name('contract.decide');
  });
  Route::middleware('role:superadmin')->prefix('admin')->name('admin.')->group(function(){
    Route::get('/pengguna',[AdminController::class,'users'])->name('users');
    Route::get('/pengguna/tambah',[AdminController::class,'userForm'])->name('users.create');
    Route::post('/pengguna',[AdminController::class,'userStore'])->name('users.store');
    Route::get('/pengguna/{user}/ubah',[AdminController::class,'userEdit'])->name('users.edit');
    Route::put('/pengguna/{user}',[AdminController::class,'userUpdate'])->name('users.update');
  });
});
