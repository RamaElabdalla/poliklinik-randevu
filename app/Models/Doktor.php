<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doktor extends Model
{
    protected $table = 'doktorlar';

    public $timestamps = false;

    protected $fillable = ['kullanici_id', 'uzmanlik_id', 'unvan', 'oda_no', 'telefon'];

    public function kullanici()
    {
        return $this->belongsTo(User::class, 'kullanici_id');
    }

    public function uzmanlik()
    {
        return $this->belongsTo(Uzmanlik::class, 'uzmanlik_id');
    }

    public function randevular()
    {
        return $this->hasMany(Randevu::class, 'doktor_id');
    }

    public function takvimler()
    {
        return $this->hasMany(DoktorTakvimi::class, 'doktor_id');
    }
}