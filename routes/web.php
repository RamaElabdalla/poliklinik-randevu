<?php

use App\Http\Controllers\DoktorController;
use App\Http\Controllers\DoktorPanelController;
use App\Http\Controllers\KimlikController;
use App\Http\Controllers\RandevuController;
use App\Http\Controllers\TakvimController;
use App\Http\Controllers\UzmanlikController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check() ? redirect()->route('panel') : redirect()->route('giris');
});

Route::middleware('guest')->group(function () {
    Route::get('/giris', [KimlikController::class, 'girisFormu'])->name('giris');
    Route::post('/giris', [KimlikController::class, 'giris']);
    Route::get('/kayit', [KimlikController::class, 'kayitFormu'])->name('kayit');
    Route::post('/kayit', [KimlikController::class, 'kayit']);
});

Route::middleware('auth')->group(function () {
    Route::post('/cikis', [KimlikController::class, 'cikis'])->name('cikis');

    Route::get('/panel', function () {
        return view('panel');
    })->name('panel');

    Route::middleware('rol:hasta')->prefix('hasta')->name('hasta.')->group(function () {
        Route::get('/randevularim', [RandevuController::class, 'index'])->name('randevular');
        Route::get('/randevu-al', [RandevuController::class, 'create'])->name('randevu-al');
        Route::get('/saatler', [RandevuController::class, 'saatler'])->name('saatler');
        Route::post('/randevu-al', [RandevuController::class, 'store'])->name('randevu-kaydet');
        Route::post('/randevu/{randevu}/iptal', [RandevuController::class, 'iptal'])->name('randevu-iptal');
    });

    Route::middleware('rol:doktor')->prefix('doktor')->name('doktor.')->group(function () {
        Route::get('/randevular', [DoktorPanelController::class, 'index'])->name('randevular');
        Route::post('/randevu/{randevu}/durum', [DoktorPanelController::class, 'durum'])->name('durum');
        Route::post('/randevu/{randevu}/not', [DoktorPanelController::class, 'notEkle'])->name('not');

        Route::get('/takvim', [TakvimController::class, 'index'])->name('takvim');
        Route::post('/takvim/calisma', [TakvimController::class, 'calismaEkle'])->name('calisma-ekle');
        Route::post('/takvim/izin', [TakvimController::class, 'izinEkle'])->name('izin-ekle');
        Route::delete('/takvim/{takvim}', [TakvimController::class, 'sil'])->name('takvim-sil');
    });

    Route::middleware('rol:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('uzmanliklar', UzmanlikController::class)
            ->parameters(['uzmanliklar' => 'uzmanlik'])
            ->except(['show']);

        Route::resource('doktorlar', DoktorController::class)
            ->parameters(['doktorlar' => 'doktor'])
            ->except(['show']);
    });
});