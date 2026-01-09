<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\KertaskerjaController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\SettinganController;
use App\Http\Controllers\SubUraianController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\TransaksiKertasKerjaController;
use App\Http\Controllers\UraianController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

//saya mencoba git
//konflik demo ke 2

//konflik demo pertama

Route::get('/', function () {
    return view('welcome');
});

//login dan logout
Route::get('/login', [UserController::class, 'login']);
Route::post('/login', [UserController::class, 'masuk'])->name('masuk');
Route::get('/logout', [UserController::class, 'keluar']);

//tampilan halaman
Route::get('/home',[HomeController::class, 'home']);
Route::get('/kertas',[KertaskerjaController::class, 'tampil']);

//form
Route::get('/gajiKarpim',[TransaksiKertasKerjaController::class,'form']);


//tampil data
Route::get('/transaksi',[TransaksiController::class,'tampil']);
Route::get('/transaksikertaskerja',[TransaksiKertasKerjaController::class,'tampil']);
Route::get('/kebun',[PlantController::class, 'tampil']);
Route::get('/uraian',[UraianController::class,'tampil']);
Route::get('/Suburaian',[SubUraianController::class, 'tampil']);
Route::get('/periode',[PeriodeController::class, 'tampil']);
Route::get('/satuan',[SatuanController::class, 'tampil']);

//setting
Route::get('/settingan',[SettinganController::class,'tampil']);
Route::post('settingan', [SettinganController::class, 'ubah']);
Route::delete('/settingan/{id}',[SettinganController::class,'hapus']);

route::get('/git',[SettinganController::class, 'git']);


//ini adalah coba1