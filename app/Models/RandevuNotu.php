<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RandevuNotu extends Model
{
    protected $table = 'randevu_notlari';

    public $timestamps = false;

    protected $fillable = ['randevu_id', 'not_metni'];

    public function randevu()
    {
        return $this->belongsTo(Randevu::class, 'randevu_id');
    }
}