<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalKegiatanController;
use App\Http\Controllers\PembagianTugasController;
use App\Http\Controllers\PendahuluanController;
use App\Models\PembagianTugas;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenetapanTimPenyusunController;

Route::get('/', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('kerangka')->group(function () {
    Route::get('/evaluas diri & pengembangan', function () {
        return view('kerangka.evaluasi_diri_dan _pengembangan');
    })->name('kerangka.evaluasi_diri_dan _pengembangan');
    Route::get('/konsep evaluasi diri', function(){
        return view('kerangka.konsep_evaluasi_diri');
    })->name('kerangka.konsep_evaluasi_diri');
    Route::get('/indikator kinerja & kualitas', function(){
        return view('kerangka.indikator_kinerja');
    })->name('kerangka.indikator_kinerja');
    Route::get('/langkah-langkah penyusunan', function(){
        return view('kerangka.langkah_penyusunan');
    })->name('kerangka.langkah_penyusunan');
});

Route::get('/identitas_tim_penyusun', function(){
    return view('identitas_tim_penyusun');
})->name('idm');

// ROUTE PENETAPAN TIM PENYUSUN
// Route::resource('penetapan_tim_penyusun', PenetapanTimPenyusunController::class);
Route::put('penetapan_tim_penyusun/{id}', [PenetapanTimPenyusunController::class, 'update'])->name('penetapan_tim.update');
Route::get('/penetapan_tim_penyusun', [PenetapanTimPenyusunController::class, 'index'])->name('penetapan_tim_penyusun.index');
Route::resource('/penetapan_tim_penyusun', PenetapanTimPenyusunController::class);
Route::post('/penetapan_tim_penyusun/{id}', [PenetapanTimPenyusunController::class, 'store'])->name('penetapan_tim.store');

// ROUTE PEMBAGIAN TUGAS
Route::resource('pembagian_tugas', PembagianTugasController::class)->parameters([
    'pembagian_tugas' => 'pembagian_tugas',
]);

Route::get('/pencarian-tugas', [PembagianTugasController::class, 'search'])->name('pembagian_tugas.search');


// JADWAL KEGIATAN
Route::get('/jadwal_kegiatan', function() {
    return view('jadwal_kegiatan.index');
})->name('jadwal_kegiatan.index');
Route::post('/jadwal_kegiatan/upload', [JadwalKegiatanController::class, 'upload'])->name('jadwal_kegiatan.upload');


Route::get('/pelaksanaan-penyusunan', function () {
    return view('pelaksanaan_penyusunan');
})->name('pelaksanaan-penyusunan');



Route::get('/pendahuluan', function() {
    return view('pendahuluan.index');
})->name('pendahuluan.index');


Route::resource('pendahuluan', PendahuluanController::class);
