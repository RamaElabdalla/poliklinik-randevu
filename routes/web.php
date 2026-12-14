<?php

use App\Http\Controllers\DoktorController;
use App\Http\Controllers\DoktorPanelController;
use App\Http\Controllers\KimlikController;
use App\Http\Controllers\RandevuController;
use App\Http\Controllers\UzmanlikController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check() ? redirect()->route('panel') : redirect()->route('giris');
});

// Sadece misafirler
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

    // Sadece hasta
    Route::middleware('rol:hasta')->prefix('hasta')->name('hasta.')->group(function () {
        Route::get('/randevularim', [RandevuController::class, 'index'])->name('randevular');
        Route::get('/randevu-al', [RandevuController::class, 'create'])->name('randevu-al');
        Route::get('/saatler', [RandevuController::class, 'saatler'])->name('saatler');
        Route::post('/randevu-al', [RandevuController::class, 'store'])->name('randevu-kaydet');
        Route::post('/randevu/{randevu}/iptal', [RandevuController::class, 'iptal'])->name('randevu-iptal');
    });

    // Sadece doktor
    Route::middleware('rol:doktor')->prefix('doktor')->name('doktor.')->group(function () {
        Route::get('/randevular', [DoktorPanelController::class, 'index'])->name('randevular');
        Route::post('/randevu/{randevu}/durum', [DoktorPanelController::class, 'durum'])->name('durum');
        Route::post('/randevu/{randevu}/not', [DoktorPanelController::class, 'notEkle'])->name('not');
    });

    // Sadece admin
    Route::middleware('rol:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('uzmanliklar', UzmanlikController::class)
            ->parameters(['uzmanliklar' => 'uzmanlik'])
            ->except(['show']);

        Route::resource('doktorlar', DoktorController::class)
            ->parameters(['doktorlar' => 'doktor'])
            ->except(['show']);
    });
});