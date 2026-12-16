<?php

namespace App\Support;

class Telefon
{
    public const KODLAR = [
        '+90'  => '🇹🇷 Türkiye (+90)',
        '+963' => '🇸🇾 Suriye (+963)',
        '+964' => '🇮🇶 Irak (+964)',
        '+966' => '🇸🇦 Suudi Arabistan (+966)',
        '+49'  => '🇩🇪 Almanya (+49)',
        '+44'  => '🇬🇧 Birleşik Krallık (+44)',
        '+33'  => '🇫🇷 Fransa (+33)',
        '+1'   => '🇺🇸 ABD / Kanada (+1)',
    ];

    public static function kurallar(): array
    {
        return [
            'ulke_kodu' => ['required', 'in:' . implode(',', array_keys(self::KODLAR))],
            'telefon'   => ['required', 'regex:/^[1-9][0-9]{9}$/'],
        ];
    }

    public static function mesajlar(): array
    {
        return [
            'ulke_kodu.required' => 'Ülke kodu seçiniz.',
            'ulke_kodu.in'       => 'Geçersiz ülke kodu.',
            'telefon.required'   => 'Telefon numarası zorunludur.',
            'telefon.regex'      => 'Telefon numarası başında sıfır olmadan 10 haneli olmalıdır (örn. 5321234567).',
        ];
    }

    public static function birlestir(string $kod, string $numara): string
    {
        return $kod . ' ' . $numara;
    }
}