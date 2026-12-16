@extends('layouts.app')

@section('baslik', 'Kayıt Ol')

@section('icerik')
    <h2>🩺 Hasta Kaydı</h2>
    <p style="color:#64748b">Randevu almak için ücretsiz hesap oluşturun.</p>

    <form method="POST" action="{{ route('kayit') }}">
        @csrf

        <label for="ad_soyad">👤 Ad Soyad</label>
        <input type="text" id="ad_soyad" name="ad_soyad" value="{{ old('ad_soyad') }}">

        <label for="tc_no">🪪 TC Kimlik No</label>
        <input type="text" id="tc_no" name="tc_no" value="{{ old('tc_no') }}" maxlength="11">

        <label for="eposta">✉️ E-posta</label>
        <input type="email" id="eposta" name="eposta" value="{{ old('eposta') }}">

        <label for="telefon">📞 Telefon</label>
        @include('partials.telefon', ['deger' => ''])
        10

    okgf 3x
        <label for="dogum_tarihi">🎂 Doğum Tarihi (gün.ay.yıl)</label>
        <input type="text" id="dogum_tarihi" name="dogum_tarihi" class="tarih" data-gecmis="1" value="{{ old('dogum_tarihi') }}">

        <label for="sifre">🔒 Şifre</label>
        <input type="password" id="sifre" name="sifre">

        <label for="sifre_confirmation">🔒 Şifre (tekrar)</label>
        <input type="password" id="sifre_confirmation" name="sifre_confirmation">

        <button type="submit">✅ Kayıt Ol</button>
    </form>

    <p style="margin-top:20px">Zaten hesabınız var mı? <a href="{{ route('giris') }}">Giriş yapın</a></p>
@endsection