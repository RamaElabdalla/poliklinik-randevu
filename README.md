# Poliklinik Randevu ve Takip Sistemi

Veritabani Yonetim Sistemleri projesi. Laravel 13 + PostgreSQL + Eloquent + Blade.
Tum veriler sentetiktir.

## Ozellikler
- Hasta: kayit, giris, uzmanliga gore doktor secimi, bos saatlerden randevu, gecmis randevu ve doktor notlari
- Doktor: calisma saati ve izin tanimlama, randevuyu onaylama/tamamlama/iptal, not ekleme
- Admin: uzmanlik ve doktor yonetimi (CRUD)
- REST API (Sanctum token) ve Postman koleksiyonu

## Tablolar (3NF)
kullanicilar, uzmanliklar, doktorlar, doktor_takvimleri, randevular, randevu_notlari
ER diyagrami: docs/er-diyagrami.png

## Tasarim Kararlari
| Karar | Gerekce |
|---|---|
| Ayri uzmanliklar tablosu | Ad tekrar etmez, tek yerden guncellenir (3NF) |
| Tek kullanicilar tablosu + rol alani | Hasta, doktor, admin ayni giris sistemini kullanir |
| Kismi UNIQUE index (doktor_id, tarih, saat) WHERE durum <> 'iptal' | Cakisma veritabani seviyesinde engellenir, iptal edilen saat tekrar alinabilir |
| ON DELETE RESTRICT | Randevusu olan kayit silinemez, yetim kayit olusmaz |
| CHECK kisitlari (rol, durum, haftanin_gunu) | Gecersiz deger veritabanina girmez |
| bcrypt sifre | Duz metin sifre saklanmaz |
| DB::transaction (doktor ekleme) | Kullanici ve doktor kaydi birlikte olusur ya da hic olusmaz |
| Index: hasta_id, (doktor_id, randevu_tarihi) | Gecmis randevu ve bos saat sorgulari hizlanir |

## Guvenlik
- Parametreli sorgular (Eloquent / Query Builder), SQL injection korumasi
- Blade {{ }} ile cikti kacisi, XSS korumasi
- @csrf ile CSRF korumasi
- Rol bazli yetkilendirme (middleware rol:admin|doktor|hasta), yetkisiz erisimde 403
- Oturum yenileme (session regenerate)
- Kayitta rol sabit hasta, disaridan rol gonderilemez

## Kurulum
1. PHP 8.3+, Composer, PostgreSQL kur
2. composer install
3. .env.example dosyasini .env yap, DB bilgilerini gir (DB_CONNECTION=pgsql, DB_DATABASE=poliklinik)
4. php artisan key:generate
5. php artisan migrate:fresh --seed
6. php artisan serve

## Test Kullanicilari (sifre: sifre123)
| Rol | TC |
|---|---|
| Admin | 10000000001 |
| Doktor | 10000000002 (Mehmet Kaya) |
| Hasta | 10000000004 (Ayse Yilmaz) |

## REST API
POST /api/giris, GET /api/uzmanliklar, GET /api/doktorlar, GET /api/doktorlar/{id}/bos-saatler,
GET|POST /api/randevular, PATCH|DELETE /api/randevular/{id}
Kodlar: 200, 201, 401, 403, 404, 409 (cakisma), 422 (dogrulama)