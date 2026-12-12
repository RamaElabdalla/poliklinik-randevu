<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Randevu extends Model
{
    protected $table = 'randevular';

    public $timestamps = false;

    protected $fillable = ['hasta_id', 'doktor_id', 'randevu_tarihi', 'randevu_saati', 'durum'];

    public function hasta()
    {
        return $this->belongsTo(User::class, 'hasta_id');
    }

    public function doktor()
    {
        return $this->belongsTo(Doktor::class, 'doktor_id');
    }

    public function notlar()
    {
        return $this->hasMany(RandevuNotu::class, 'randevu_id');
    }
}