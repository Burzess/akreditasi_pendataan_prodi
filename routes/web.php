<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenetapanTimPenyusunController;

Route::get('/', function () {
    
    return view('dashboard');
})->name('dashboard');

Route::prefix('kerangka')->group(function () {
    Route::get('/evaluas diri & pengembangan', function () {
        return view('kerangka.evaluasi_diri_dan _pengembangan');
    })->name('kerangka.evaluasi_diri_dan _pengembangan');
    Route::get('/konsep evaluasi diri', function(){
        return view('kerangka.konsep_evaluasi_diri');
    })->name('kerangka.konsep_evaluasi_diri');
});

Route::get('/penetapan-tim-penyusun', [PenetapanTimPenyusunController::class, 'index'])->name('penetapan-tim-penyusun.index');
// Route::get('/jadwal-kegiatan', [JadwalKegiatanController::class, 'index'])->name('jadwal-kegiatan.index');
// Route::get('/pembagian-tugas', [PembagianTugasController::class, 'index'])->name('pembagian-tugas.index');

Route::get('/jadwal-kegiatan', function() {
    return view('jadwal_kegiatan.index');
})->name('jadwal-kegiatan.index');

Route::get('/pembagian-tugas', function(){
    return view('pembagian_tugas.index');
})->name('pembagian-tugas.index');

Route::get('/Pelaksanaan Penyusunan', function () {
    return view('pelaksanaan_penyusun');
})->name('pelaksanaan_penyusunan');

Route::resource('/penetapan_tim_penyusun', PenetapanTimPenyusunController::class);
