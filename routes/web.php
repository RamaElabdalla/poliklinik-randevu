<?php

use App\Http\Controllers\KimlikController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check() ? redirect()->route('panel') : redirect()->route('giris');
});

// Sadece misafirler (giris yapmamis olanlar)
Route::middleware('guest')->group(function () {
    Route::get('/giris', [KimlikController::class, 'girisFormu'])->name('giris');
    Route::post('/giris', [KimlikController::class, 'giris']);
    Route::get('/kayit', [KimlikController::class, 'kayitFormu'])->name('kayit');
    Route::post('/kayit', [KimlikController::class, 'kayit']);
});

// Sadece giris yapmis olanlar
Route::middleware('auth')->group(function () {
    Route::post('/cikis', [KimlikController::class, 'cikis'])->name('cikis');

    Route::get('/panel', function () {
        return view('panel');
    })->name('panel');

    Route::get('/admin-test', function () {
        return 'Admin sayfasi: sadece admin gorebilir.';
    })->middleware('rol:admin');

    Route::get('/doktor-test', function () {
        return 'Doktor sayfasi: sadece doktor gorebilir.';
    })->middleware('rol:doktor');
});