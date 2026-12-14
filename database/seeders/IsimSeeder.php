<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class IsimSeeder extends Seeder
{
    public function run(): void
    {
        $sifre = Hash::make('sifre123');

        $goz = DB::table('uzmanliklar')->where('uzmanlik_adi', 'Goz Hastaliklari')->value('id');
        $kbb = DB::table('uzmanliklar')->where('uzmanlik_adi', 'Kulak Burun Bogaz')->value('id');

        $doktorlar = [
            ['Yahya Dogan', '10000000010', 'yahya.dogan@poliklinik.test', $goz, '103'],
            ['Musa Atas',   '10000000011', 'musa.atas@poliklinik.test',   $kbb, '104'],
        ];

        foreach ($doktorlar as $i => [$ad, $tc, $eposta, $uzmId, $oda]) {
            $kulId = DB::table('kullanicilar')->insertGetId([
                'ad_soyad' => $ad, 'tc_no' => $tc, 'eposta' => $eposta,
                'telefon' => '0500000' . (1010 + $i), 'dogum_tarihi' => '1980-01-01',
                'sifre' => $sifre, 'rol' => 'doktor',
            ]);
            $dokId = DB::table('doktorlar')->insertGetId([
                'kullanici_id' => $kulId, 'uzmanlik_id' => $uzmId,
                'unvan' => 'Dr.', 'oda_no' => $oda, 'telefon' => '0212000' . (1003 + $i),
            ]);
            foreach ([1, 2, 3, 4, 5] as $gun) {
                DB::table('doktor_takvimleri')->insert([
                    'doktor_id' => $dokId, 'haftanin_gunu' => $gun,
                    'baslangic_saati' => '09:00', 'bitis_saati' => '12:00', 'randevu_suresi_dk' => 15,
                ]);
            }
        }

        $hastalar = [
            'Rama Elabdalla', 'Havle Elkadir', 'Zuleyha Yiner', 'Muhammed Sait Yilmaz',
            'Enmar Huseyin', 'Hazim Ablak', 'Nedime Bayrakdar', 'Emine Ozdemir',
            'Munir Muhammed', 'Bashar Hajahmad',
        ];

        foreach ($hastalar as $i => $ad) {
            $no = 12 + $i;
            DB::table('kullanicilar')->insert([
                'ad_soyad' => $ad,
                'tc_no' => '100000000' . $no,
                'eposta' => 'hasta' . $no . '@poliklinik.test',
                'telefon' => '05000000' . $no,
                'dogum_tarihi' => '2000-01-01',
                'sifre' => $sifre, 'rol' => 'hasta',
            ]);
        }
    }
}