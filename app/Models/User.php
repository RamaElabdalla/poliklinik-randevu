<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'kullanicilar';

    public $timestamps = false;

    protected $fillable = [
        'ad_soyad', 'tc_no', 'eposta', 'telefon', 'dogum_tarihi', 'sifre', 'rol',
    ];

    protected $hidden = ['sifre'];

    protected function casts(): array
    {
        return ['sifre' => 'hashed'];
    }

    public function getAuthPassword()
    {
        return $this->sifre;
    }

    public function doktor()
    {
        return $this->hasOne(Doktor::class, 'kullanici_id');
    }

    public function randevular()
    {
        return $this->hasMany(Randevu::class, 'hasta_id');
    }
}