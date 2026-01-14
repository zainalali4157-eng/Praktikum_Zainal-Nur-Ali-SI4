<?php 
use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\JadwalController;
Route::get('/', function () { 
return view('welcome'); 
}); 
Route::get('/home', [HomeController::class, 'index'])->name('home'); 
Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index'); 
Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('submit');
Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');