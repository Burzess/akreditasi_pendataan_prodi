<?php

use App\Http\Controllers\AnalisisPenetapanProgramController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IdentitasPengusulController;
use App\Http\Controllers\IdentitasTimPenyusunController;
use App\Http\Controllers\JadwalKegiatanController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\PembagianTugasController;
use App\Http\Controllers\PendahuluanController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\RingkasanEksekutifController;
use App\Http\Controllers\SuplemenProgramStudiController;
use App\Models\Periode;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenetapanTimPenyusunController;
use App\Http\Controllers\KataPengantarController;
use App\Http\Controllers\KondisiEksternalController;
use App\Http\Controllers\ProfilUnitController;
use App\Http\Controllers\PenetapanController;
use App\Http\Controllers\PelaksanaanController;
use App\Http\Controllers\EvaluasiController;
use App\Http\Controllers\PengendalianController;
use App\Http\Controllers\PeningkatanController;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('password.update');


Route::middleware(['auth'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', function () {
        $totalPengguna = User::count();
        $periodes = Periode::all();
        return view('dashboard', compact('totalPengguna', 'periodes'));
    })->name('dashboard');

    // Route::get('file',function(){
    //     return response()->file(storage_path('app/public/analisis_penetapan_program/SWOT/SWOT_2023-2024_1620815958.pdf'));
    // })->name('private.file');

    Route::get('file/{filename}', function ($filename) {
        if (!Storage::disk('public')->exists($filename)) {
            abort(404);
        }

        return Response::make(Storage::disk('public')->get($filename), 200, [
            'Content-Type' => Storage::disk('public')->mimeType($filename),
            'Content-Disposition' => 'inline; filename="' . basename($filename) . '"'
        ]);
    })->where('filename', '.*')->name('private.file');

    Route::post('/save-periode', [PeriodeController::class, 'savePeriode']);

    Route::middleware(['check.periode'])->group(function () {
        Route::prefix('kerangka')->group(function () {
            Route::get('/evaluas diri & pengembangan', function () {
                return view('pages.kerangka.evaluasi_diri_dan _pengembangan');
            })->name('kerangka.evaluasi_diri_dan _pengembangan');
            Route::get('/konsep evaluasi diri', function () {
                return view('pages.kerangka.konsep_evaluasi_diri');
            })->name('kerangka.konsep_evaluasi_diri');
            Route::get('/indikator kinerja & kualitas', function () {
                return view('pages.kerangka.indikator_kinerja');
            })->name('kerangka.indikator_kinerja');
            Route::get('/langkah-langkah penyusunan', function () {
                return view('pages.kerangka.langkah_penyusunan');
            })->name('kerangka.langkah_penyusunan');
        });

        Route::get('/identitas_tim_penyusun', [IdentitasTimPenyusunController::class, 'index'])->name('identitas_tim_penyusun.index');
        Route::get('/get', [IdentitasTimPenyusunController::class, 'getData'])->name('identitas_tim_penyusun.getData');
        Route::get('/search_identitas_tim_penyusun', [IdentitasTimPenyusunController::class, 'search'])->name('identitas_tim_penyusun.search');
        Route::get('/identitas_tim_penyusun/create', [IdentitasTimPenyusunController::class, 'create'])->name('identitas_tim_penyusun.create');
        Route::post('/identitas_tim_penyusun', [IdentitasTimPenyusunController::class, 'store'])->name('identitas_tim_penyusun.store');
        Route::get('/identitas_tim_penyusun/edit/{id}', [IdentitasTimPenyusunController::class, 'edit'])->name('identitas_tim_penyusun.edit');
        Route::put('/identitas_tim_penyusun/{id}', [IdentitasTimPenyusunController::class, 'update'])->name('identitas_tim_penyusun.update');
        Route::delete('/identitas_tim_penyusun/{id}', [IdentitasTimPenyusunController::class, 'destroy'])->name('identitas_tim_penyusun.destroy');

        // ROUTE PENETAPAN TIM PENYUSUN
        Route::prefix('penetapan_tim_penyusun')->group(function () {
            Route::get('/', [PenetapanTimPenyusunController::class, 'index'])->name('penetapan_tim_penyusun.index');
            Route::post('/', [PenetapanTimPenyusunController::class, 'store'])->name('penetapan_tim_penyusun.store');
            Route::put('/{penetapan_tim_penyusun}', [PenetapanTimPenyusunController::class, 'update'])->name('penetapan_tim_penyusun.update');
            Route::delete('/{penetapan_tim_penyusun}', [PenetapanTimPenyusunController::class, 'destroy'])->name('penetapan_tim_penyusun.destroy');
        });

        // ROUTE PEMBAGIAN TUGAS
        Route::prefix('pembagian_tugas')->group(function () {
            Route::get('/', [PembagianTugasController::class, 'index'])->name('pembagian_tugas.index');
            Route::post('/', [PembagianTugasController::class, 'store'])->name('pembagian_tugas.store');
            Route::put('/{pembagian_tugas}', [PembagianTugasController::class, 'update'])->name('pembagian_tugas.update');
            Route::delete('/{pembagian_tugas}', [PembagianTugasController::class, 'destroy'])->name('pembagian_tugas.destroy');
        });

        // JADWAL KEGIATAN
        Route::prefix('jadwal_kegiatan')->group(function () {
            Route::get('/', [JadwalKegiatanController::class, 'index'])->name('jadwal_kegiatan.index');
            Route::post('/upload', [JadwalKegiatanController::class, 'store'])->name('jadwal_kegiatan.store');
            Route::put('/{id}', [JadwalKegiatanController::class, 'update'])->name('jadwal_kegiatan.update');
            Route::delete('/{id}', [JadwalKegiatanController::class, 'destroy'])->name('jadwal_kegiatan.destroy');

            // Route untuk DataTables
            Route::get('/data', [JadwalKegiatanController::class, 'getData'])->name('jadwal_kegiatan.data');
        });

        // PAGE LAPORAN EVALUASI DIRI
        Route::get('/laporan_evaluasi_diri', function () {
            return view('pages.laporan_evaluasi_diri');
        })->name('laporan_evaluasi_diri');

        Route::get('/pendahuluan', [PendahuluanController::class, 'index'])->name('pendahuluan.index');
        Route::post('/pendahuluan', [PendahuluanController::class, 'store'])->name('pendahuluan.store');
        Route::put('/pendahuluan/{id}', [PendahuluanController::class, 'update'])->name('pendahuluan.update');


        Route::resource('profil_unit', ProfilUnitController::class);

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


        Route::get('/suplemen_program_studi', [SuplemenProgramStudiController::class, 'index'])->name('suplemen_program_studi.index');
        Route::get('/suplemen_program_studi/create', [SuplemenProgramStudiController::class, 'create'])->name('suplemen_program_studi.create');
        Route::post('/suplemen_program_studi', [SuplemenProgramStudiController::class, 'store'])->name('suplemen_program_studi.store');
        Route::get('/suplemen_program_studi/{id}/edit', [SuplemenProgramStudiController::class, 'edit'])->name('suplemen_program_studi.edit');
        Route::put('/suplemen_program_studi/{id}', [SuplemenProgramStudiController::class, 'update'])->name('suplemen_program_studi.update');

        Route::get('/matakuliah/{id}/edit', [MatakuliahController::class, 'edit'])->name('matakuliah.edit');
        Route::put('/matakuliah/{id}', [MatakuliahController::class, 'update'])->name('matakuliah.update');

        Route::get('/analisis_penetapan_program', [AnalisisPenetapanProgramController::class, 'index'])->name('analisis_penetapan_program.index');
        Route::get('/analisis_penetapan_program/create', [AnalisisPenetapanProgramController::class, 'create'])->name('analisis_penetapan_program.create');
        Route::get('/analisis_penetapan_program/{id}/edit', [AnalisisPenetapanProgramController::class, 'edit'])->name('analisis_penetapan_program.edit');
        Route::post('/analisis_penetapan_program', [AnalisisPenetapanProgramController::class, 'store'])->name('analisis_penetapan_program.store');
        Route::put('/analisis_penetapan_program/{id}', [AnalisisPenetapanProgramController::class, 'update'])->name('analisis_penetapan_program.update');

        // Kriteria routes
        Route::prefix('kriteria')->group(function () {
            Route::get('/{kriteria_id?}', [KriteriaController::class, 'show'])->name('kriteria.show');

            // Penetapan routes
            Route::get('/{kriteria_id}/penetapan', [PenetapanController::class, 'index'])->name('penetapan.index');
            Route::get('/{kriteria_id}/penetapan/create', [PenetapanController::class, 'create'])->name('penetapan.create');
            Route::post('/{kriteria_id}/penetapan', [PenetapanController::class, 'store'])->name('penetapan.store');
            Route::get('/{kriteria_id}/penetapan/{penetapan}/edit', [PenetapanController::class, 'edit'])->name('penetapan.edit');
            Route::put('/{kriteria_id}/penetapan/{penetapan}', [PenetapanController::class, 'update'])->name('penetapan.update');
            Route::delete('/{kriteria_id}/penetapan/{penetapan}', [PenetapanController::class, 'destroy'])->name('penetapan.destroy');

            // Pelaksanaan routes
            Route::get('/{kriteria_id}/pelaksanaan', [PelaksanaanController::class, 'index'])->name('pelaksanaan.index');
            Route::get('/{kriteria_id}/pelaksanaan/create', [PelaksanaanController::class, 'create'])->name('pelaksanaan.create');
            Route::post('/{kriteria_id}/pelaksanaan', [PelaksanaanController::class, 'store'])->name('pelaksanaan.store');
            Route::get('/{kriteria_id}/pelaksanaan/{pelaksanaan}/edit', [PelaksanaanController::class, 'edit'])->name('pelaksanaan.edit');
            Route::put('/{kriteria_id}/pelaksanaan/{pelaksanaan}', [PelaksanaanController::class, 'update'])->name('pelaksanaan.update');
            Route::delete('/{kriteria_id}/pelaksanaan/{pelaksanaan}', [PelaksanaanController::class, 'destroy'])->name('pelaksanaan.destroy');

           // Evaluasi routes
            Route::get('/{kriteria_id}/evaluasi', [EvaluasiController::class, 'index'])->name('evaluasi.index');
            Route::get('/{kriteria_id}/evaluasi/create', [EvaluasiController::class, 'create'])->name('evaluasi.create');
            Route::post('/{kriteria_id}/evaluasi', [EvaluasiController::class, 'store'])->name('evaluasi.store');
            Route::get('/{kriteria_id}/evaluasi/{evaluasi}/edit', [EvaluasiController::class, 'edit'])->name('evaluasi.edit');
            Route::put('/{kriteria_id}/evaluasi/{evaluasi}', [EvaluasiController::class, 'update'])->name('evaluasi.update');
            Route::delete('/{kriteria_id}/evaluasi/{evaluasi}', [EvaluasiController::class, 'destroy'])->name('evaluasi.destroy');

            // Pengendalian routes
            Route::get('/{kriteria_id}/pengendalian', [PengendalianController::class, 'index'])->name('pengendalian.index');
            Route::get('/{kriteria_id}/pengendalian/create', [PengendalianController::class, 'create'])->name('pengendalian.create');
            Route::post('/{kriteria_id}/pengendalian', [PengendalianController::class, 'store'])->name('pengendalian.store');
            Route::get('/{kriteria_id}/pengendalian/{pengendalian}/edit', [PengendalianController::class, 'edit'])->name('pengendalian.edit');
            Route::put('/{kriteria_id}/pengendalian/{pengendalian}', [PengendalianController::class, 'update'])->name('pengendalian.update');

            // Peningkatan routes
            Route::get('/{kriteria_id}/peningkatan', [PeningkatanController::class, 'index'])->name('peningkatan.index');
            Route::get('/{kriteria_id}/peningkatan/create', [PeningkatanController::class, 'create'])->name('peningkatan.create');
            Route::post('/{kriteria_id}/peningkatan', [PeningkatanController::class, 'store'])->name('peningkatan.store');
            Route::get('/{kriteria_id}/peningkatan/{peningkatan}/edit', [PeningkatanController::class, 'edit'])->name('peningkatan.edit');
            Route::put('/{kriteria_id}/peningkatan/{peningkatan}', [PeningkatanController::class, 'update'])->name('peningkatan.update');

        });
    });
});
