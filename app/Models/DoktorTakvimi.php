<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoktorTakvimi extends Model
{
    protected $table = 'doktor_takvimleri';

    public $timestamps = false;

    protected $fillable = [
        'doktor_id', 'haftanin_gunu', 'baslangic_saati', 'bitis_saati',
        'randevu_suresi_dk', 'izin_tarihi', 'izin_mi',
    ];

    protected $casts = [
        'izin_mi' => 'boolean',
    ];

    public function doktor()
    {
        return $this->belongsTo(Doktor::class, 'doktor_id');
    }
}