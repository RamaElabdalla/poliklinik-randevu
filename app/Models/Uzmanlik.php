<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Uzmanlik extends Model
{
    protected $table = 'uzmanliklar';

    public $timestamps = false;

    protected $fillable = ['uzmanlik_adi', 'aciklama'];

    public function doktorlar()
    {
        return $this->hasMany(Doktor::class, 'uzmanlik_id');
    }
}