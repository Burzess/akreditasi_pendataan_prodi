<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\IdentitasPengusulController;
use App\Http\Controllers\JadwalKegiatanController;
use App\Http\Controllers\PembagianTugasController;
use App\Http\Controllers\PendahuluanController;
use App\Http\Controllers\RingkasanEksekutifController;
use App\Models\PembagianTugas;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenetapanTimPenyusunController;
use App\Http\Controllers\KataPengantarController;
use App\Http\Controllers\KondisiEksternalController;

Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        $totalPengguna = User::count();
        return view('dashboard', compact('totalPengguna'));
    })->name('dashboard');

    Route::prefix('kerangka')->group(function () {
        Route::get('/evaluas diri & pengembangan', function () {
            return view('kerangka.evaluasi_diri_dan _pengembangan');
        })->name('kerangka.evaluasi_diri_dan _pengembangan');
        Route::get('/konsep evaluasi diri', function () {
            return view('kerangka.konsep_evaluasi_diri');
        })->name('kerangka.konsep_evaluasi_diri');
        Route::get('/indikator kinerja & kualitas', function () {
            return view('kerangka.indikator_kinerja');
        })->name('kerangka.indikator_kinerja');
        Route::get('/langkah-langkah penyusunan', function () {
            return view('kerangka.langkah_penyusunan');
        })->name('kerangka.langkah_penyusunan');
    });

    Route::get('/identitas_tim_penyusun', function () {
        return view('identitas_tim_penyusun');
    })->name('idm');

    // ROUTE PENETAPAN TIM PENYUSUN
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
    Route::get('/jadwal_kegiatan', function () {
        return view('jadwal_kegiatan.index');
    })->name('jadwal_kegiatan.index');
    Route::post('/jadwal_kegiatan/upload', [JadwalKegiatanController::class, 'upload'])->name('jadwal_kegiatan.upload');

    // PAGE LAPORAN EVALUASI DIRI
    Route::get('/laporan_evaluasi_diri', function () {
        return view('pages.laporan_evaluasi_diri');
    })->name('laporan_evaluasi_diri');

    Route::get('/pelaksanaan-penyusunan', function () {
        return view('pelaksanaan_penyusunan');
    })->name('pelaksanaan-penyusunan');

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


    Route::get('/pendahuluan', function () {
        return view('pendahuluan.index');
    })->name('pendahuluan.index');


    Route::get('/kriteria', function () {
        return redirect('/kriteria/c1');
    })->name('kriteria.redirect');

    Route::resource('pendahuluan', PendahuluanController::class);

    Route::get('/profil_unit', function () {
        return view('profil_unit.index');
    })->name('profil_unit.index');

    Route::resource('identitas_pengusul', IdentitasPengusulController::class)->names([
        'index' => 'identitas_pengusul.index',
        'create' => 'identitas_pengusul.create',
        'store' => 'identitas_pengusul.store',
        'edit' => 'identitas_pengusul.edit',
        'update' => 'identitas_pengusul.update',
        'destroy' => 'identitas_pengusul.destroy',
    ]);

    Route::get('/kata_pengantar', [KataPengantarController::class, 'index'])->name('kataPengantar.index');
    Route::post('/kata_pengantar', [KataPengantarController::class, 'store'])->name('kataPengantar.store');
    Route::put('/kata_pengantar/{id}', [KataPengantarController::class, 'update'])->name('kataPengantar.update');

    Route::get('/ringkasan_eksekutif', [RingkasanEksekutifController::class, 'index'])->name('ringkasanEksekutif.index');
    Route::post('/ringkasan_eksekutif', [RingkasanEksekutifController::class, 'store'])->name('ringkasanEksekutif.store');
    Route::put('/ringkasan_eksekutif/{id}', [RingkasanEksekutifController::class, 'update'])->name('ringkasanEksekutif.update');

    Route::get('/kondisi_eksternal', [KondisiEksternalController::class, 'index'])->name('kondisiEksternal.index');
    Route::post('/kondisi_eksternal', [KondisiEksternalController::class, 'store'])->name('kondisiEksternal.store');
    Route::put('/kondisi_eksternal/{id}', [KondisiEksternalController::class, 'update'])->name('kondisiEksternal.update');
});
