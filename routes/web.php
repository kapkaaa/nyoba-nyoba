<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('oi', function () {
    return "urya oi";
});

Route::get('coba', function () {
    return view('coba');
});

route::get('siswa', [SiswaController::class, 'index']);