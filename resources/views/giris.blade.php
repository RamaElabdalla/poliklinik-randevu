@extends('layouts.app')

@section('baslik', 'Giris Yap')

@section('icerik')
    <h2>Giris Yap</h2>
    <form method="POST" action="{{ route('giris') }}">
        @csrf
        <label for="tc_no">TC Kimlik No</label>
        <input type="text" id="tc_no" name="tc_no" value="{{ old('tc_no') }}" maxlength="11">

        <label for="sifre">Sifre</label>
        <input type="password" id="sifre" name="sifre">

        <button type="submit">Giris Yap</button>
    </form>
    <p>Hesabin yok mu? <a href="{{ route('kayit') }}">Kayit ol</a></p>
@endsection