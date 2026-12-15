<?php

use App\Http\Controllers\Api\ApiController;
use Illuminate\Support\Facades\Route;

Route::post('/giris', [ApiController::class, 'giris']);
Route::get('/uzmanliklar', [ApiController::class, 'uzmanliklar']);
Route::get('/doktorlar', [ApiController::class, 'doktorlar']);
Route::get('/doktorlar/{id}/bos-saatler', [ApiController::class, 'bosSaatler']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/randevular', [ApiController::class, 'randevular']);
    Route::post('/randevular', [ApiController::class, 'store']);
    Route::patch('/randevular/{id}', [ApiController::class, 'guncelle']);
    Route::delete('/randevular/{id}', [ApiController::class, 'iptal']);
});