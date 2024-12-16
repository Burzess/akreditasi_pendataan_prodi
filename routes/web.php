<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenetapanTimPenyusunController;

Route::get('/', function () {
    return view('dashboard');
});


Route::resource('penetapan_tim_penyusun', PenetapanTimPenyusunController::class);
