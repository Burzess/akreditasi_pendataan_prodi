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
})->name('dashboard');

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

Route::get('/kondisi_external', function() {
    return view('kondisi_external.index');
})->name('kondisi_external.index');

Route::get('/kriteria', function () {
    return redirect('/kriteria/c1');
})->name('kriteria.redirect');

//------- Kriteria C1 ---------------

Route::get('/kriteria/c1', function () {
    return view('kriteria.c1.index');
})->name('kriteria.c1.index');

Route::get('/kriteria/c1/penetapan', function () {
    return view('kriteria.c1.penetapan');
})->name('kriteria.c1.penetapan');

Route::get('/kriteria/c1/pelaksanaan', function () {
    return view('kriteria.c1.pelaksanaan');
})->name('kriteria.c1.pelaksanaan');

Route::get('/kriteria/c1/evaluasi', function () {
    return view('kriteria.c1.evaluasi');
})->name('kriteria.c1.evaluasi');

Route::get('/kriteria/c1/pengendalian', function () {
    return view('kriteria.c1.pengendalian');
})->name('kriteria.c1.pengendalian');

Route::get('/kriteria/c1/peningkatan', function () {
    return view('kriteria.c1.peningkatan');
})->name('kriteria.c1.peningkatan');

//-------- Kriteria C2 ---------------

Route::get('/kriteria/c12', function () {
    return view('kriteria.c2.index');
})->name('kriteria.c2.index');

Route::get('/kriteria/c3', function () {
    return view('kriteria.c3.index');
})->name('kriteria.c3.index');

Route::get('/kriteria/c4', function () {
    return view('kriteria.c4.index');
})->name('kriteria.c4.index');

Route::get('/kriteria/c5', function () {
    return view('kriteria.c5.index');
})->name('kriteria.c5.index');

Route::get('/kriteria/c6', function () {
    return view('kriteria.c6.index');
})->name('kriteria.c6.index');

Route::get('/kriteria/c7', function () {
    return view('kriteria.c7.index');
})->name('kriteria.c7.index');

Route::get('/kriteria/c8', function () {
    return view('kriteria.c8.index');
})->name('kriteria.c8.index');

Route::get('/kriteria/c9', function () {
    return view('kriteria.c9.index');
})->name('kriteria.c9.index');


Route::resource('pendahuluan', PendahuluanController::class);

Route::get('/profil_unit', function() {
    return view('profil_unit.index');
})->name('profil_unit.index');

Route::get('/identitas_penyusun', function() {
    return view('identitas_tim_penyusun');
})->name('identitas_tim_penyusun');

Route::get('/identitas_pengusul', function() {
    return view('identitas_pengusul.index');
})->name('identitas_pengusul.index');
