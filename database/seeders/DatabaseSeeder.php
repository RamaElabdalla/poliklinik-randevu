<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $sifre = Hash::make('sifre123');

        // Uzmanliklar
        $kardiyoloji = DB::table('uzmanliklar')->insertGetId(['uzmanlik_adi' => 'Kardiyoloji', 'aciklama' => 'Kalp ve damar hastaliklari']);
        $dahiliye    = DB::table('uzmanliklar')->insertGetId(['uzmanlik_adi' => 'Dahiliye', 'aciklama' => 'Ic hastaliklari']);
        DB::table('uzmanliklar')->insert([
            ['uzmanlik_adi' => 'Goz Hastaliklari', 'aciklama' => 'Goz muayenesi ve tedavisi'],
            ['uzmanlik_adi' => 'Kulak Burun Bogaz', 'aciklama' => 'KBB hastaliklari'],
        ]);

        // Kullanicilar
        DB::table('kullanicilar')->insert([
            'ad_soyad' => 'Sistem Yoneticisi', 'tc_no' => '10000000001', 'eposta' => 'admin@poliklinik.test',
            'telefon' => '05000000001', 'dogum_tarihi' => '1985-01-01', 'sifre' => $sifre, 'rol' => 'admin',
        ]);
        $doktor1Kul = DB::table('kullanicilar')->insertGetId([
            'ad_soyad' => 'Mehmet Kaya', 'tc_no' => '10000000002', 'eposta' => 'mehmet.kaya@poliklinik.test',
            'telefon' => '05000000002', 'dogum_tarihi' => '1975-05-10', 'sifre' => $sifre, 'rol' => 'doktor',
        ]);
        $doktor2Kul = DB::table('kullanicilar')->insertGetId([
            'ad_soyad' => 'Elif Sahin', 'tc_no' => '10000000003', 'eposta' => 'elif.sahin@poliklinik.test',
            'telefon' => '05000000003', 'dogum_tarihi' => '1980-08-20', 'sifre' => $sifre, 'rol' => 'doktor',
        ]);
        $ayse = DB::table('kullanicilar')->insertGetId([
            'ad_soyad' => 'Ayse Yilmaz', 'tc_no' => '10000000004', 'eposta' => 'ayse@poliklinik.test',
            'telefon' => '05000000004', 'dogum_tarihi' => '1995-03-15', 'sifre' => $sifre, 'rol' => 'hasta',
        ]);
        $ali = DB::table('kullanicilar')->insertGetId([
            'ad_soyad' => 'Ali Demir', 'tc_no' => '10000000005', 'eposta' => 'ali@poliklinik.test',
            'telefon' => '05000000005', 'dogum_tarihi' => '1990-11-02', 'sifre' => $sifre, 'rol' => 'hasta',
        ]);
        DB::table('kullanicilar')->insert([
            'ad_soyad' => 'Can Ozturk', 'tc_no' => '10000000006', 'eposta' => 'can@poliklinik.test',
            'telefon' => '05000000006', 'dogum_tarihi' => '2000-07-07', 'sifre' => $sifre, 'rol' => 'hasta',
        ]);

        // Doktorlar
        $d1 = DB::table('doktorlar')->insertGetId([
            'kullanici_id' => $doktor1Kul, 'uzmanlik_id' => $kardiyoloji, 'unvan' => 'Dr.', 'oda_no' => '101', 'telefon' => '02120000001',
        ]);
        $d2 = DB::table('doktorlar')->insertGetId([
            'kullanici_id' => $doktor2Kul, 'uzmanlik_id' => $dahiliye, 'unvan' => 'Uzm. Dr.', 'oda_no' => '102', 'telefon' => '02120000002',
        ]);

        // Haftalik calisma saatleri (1=Pazartesi ... 5=Cuma)
        foreach ([$d1, $d2] as $doktorId) {
            foreach ([1, 2, 3, 4, 5] as $gun) {
                DB::table('doktor_takvimleri')->insert([
                    'doktor_id' => $doktorId, 'haftanin_gunu' => $gun,
                    'baslangic_saati' => '09:00', 'bitis_saati' => '12:00', 'randevu_suresi_dk' => 15,
                ]);
            }
        }

        // Ornek izin gunu
        DB::table('doktor_takvimleri')->insert([
            'doktor_id' => $d1, 'izin_tarihi' => '2026-12-18', 'izin_mi' => true,
        ]);

        // Randevular
        $r1 = DB::table('randevular')->insertGetId([
            'hasta_id' => $ayse, 'doktor_id' => $d1, 'randevu_tarihi' => '2026-12-14', 'randevu_saati' => '09:30', 'durum' => 'onaylandi',
        ]);
        DB::table('randevular')->insert([
            'hasta_id' => $ali, 'doktor_id' => $d1, 'randevu_tarihi' => '2026-12-14', 'randevu_saati' => '09:45', 'durum' => 'beklemede',
        ]);
        DB::table('randevular')->insert([
            'hasta_id' => $ayse, 'doktor_id' => $d2, 'randevu_tarihi' => '2026-12-15', 'randevu_saati' => '10:00', 'durum' => 'tamamlandi',
        ]);

        // Randevu notu
        DB::table('randevu_notlari')->insert([
            'randevu_id' => $r1, 'not_metni' => 'Hasta tansiyon kontrolu icin geldi. 2 hafta sonra tekrar kontrol.',
        ]);

        // Gercek isimli ek kullanicilar
        $this->call(IsimSeeder::class);
    }
}