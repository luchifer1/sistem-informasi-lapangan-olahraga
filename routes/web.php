<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\HomeController;
use App\Models\Lapangan;

Route::get('/', [HomeController::class,'index']);

Route::get('/login', [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'authenticate']);
Route::get('/logout', [LoginController::class, 'logout']);

Route::get('/lapangan-publik',[HomeController::class,'lapangan']);
Route::get('/detail-lapangan/{id}',[HomeController::class,'detail']);

Route::post('/contact/send',[HomeController::class,'sendContact']);

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::middleware('auth.custom')->group(function () {

    Route::get('/dashboard', function () {

        $total = Lapangan::count();
        $baik = Lapangan::where('kondisi','Baik')->count();
        $perbaikan = Lapangan::where('kondisi','Perlu Perbaikan')->count();

        return view('dashboard', compact('total','baik','perbaikan'));

    });

    Route::get('/lapangan',[LapanganController::class,'index']);
    Route::get('/lapangan/create',[LapanganController::class,'create']);
    Route::post('/lapangan/store',[LapanganController::class,'store']);

    Route::get('/lapangan/edit/{id}',[LapanganController::class,'edit']);
    Route::post('/lapangan/update/{id}',[LapanganController::class,'update']);

    Route::get('/lapangan/delete/{id}',[LapanganController::class,'delete']);

    Route::get('/lapangan/pdf',[LapanganController::class,'pdf']);

});