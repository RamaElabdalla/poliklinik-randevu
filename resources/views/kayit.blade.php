@extends('layouts.app')

@section('baslik', 'Kayit Ol')

@section('icerik')
    <h2>Hasta Kaydi</h2>
    <form method="POST" action="{{ route('kayit') }}">
        @csrf
        <label for="ad_soyad">Ad Soyad</label>
        <input type="text" id="ad_soyad" name="ad_soyad" value="{{ old('ad_soyad') }}">

        <label for="tc_no">TC Kimlik No</label>
        <input type="text" id="tc_no" name="tc_no" value="{{ old('tc_no') }}" maxlength="11">

        <label for="eposta">E-posta</label>
        <input type="email" id="eposta" name="eposta" value="{{ old('eposta') }}">

        <label for="telefon">Telefon</label>
        <input type="text" id="telefon" name="telefon" value="{{ old('telefon') }}">

        <label for="dogum_tarihi">Dogum Tarihi</label>
        <input type="date" id="dogum_tarihi" name="dogum_tarihi" value="{{ old('dogum_tarihi') }}">

        <label for="sifre">Sifre</label>
        <input type="password" id="sifre" name="sifre">

        <label for="sifre_confirmation">Sifre (tekrar)</label>
        <input type="password" id="sifre_confirmation" name="sifre_confirmation">

        <button type="submit">Kayit Ol</button>
    </form>
    <p>Zaten hesabin var mi? <a href="{{ route('giris') }}">Giris yap</a></p>
@endsection