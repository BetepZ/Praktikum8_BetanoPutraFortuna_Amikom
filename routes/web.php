<?php

use App\Http\Controllers\Latihan\LatihanController;
use App\Http\Controllers\pwlController;
use Illuminate\Support\Facades\Route;


Route::get('/profil', function () {
    return view('profil');
});

Route::get('/latihan',  [LatihanController::class,'coba']);
Route::get('pwl',  [pwlController::class,'index']);