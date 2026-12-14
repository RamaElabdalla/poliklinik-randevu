@extends('layouts.app')

@section('baslik', $doktor->exists ? 'Doktor Duzenle' : 'Yeni Doktor')

@section('icerik')
    <h2>{{ $doktor->exists ? 'Doktor Duzenle' : 'Yeni Doktor' }}</h2>

    <form method="POST"
          action="{{ $doktor->exists ? route('admin.doktorlar.update', $doktor) : route('admin.doktorlar.store') }}">
        @csrf
        @if ($doktor->exists)
            @method('PUT')
            <p><strong>{{ $doktor->kullanici->ad_soyad }}</strong> (TC: {{ $doktor->kullanici->tc_no }})</p>
        @else
            <label for="ad_soyad">Ad Soyad</label>
            <input type="text" id="ad_soyad" name="ad_soyad" value="{{ old('ad_soyad') }}">

            <label for="tc_no">TC Kimlik No</label>
            <input type="text" id="tc_no" name="tc_no" maxlength="11" value="{{ old('tc_no') }}">

            <label for="eposta">E-posta</label>
            <input type="email" id="eposta" name="eposta" value="{{ old('eposta') }}">

            <label for="sifre">Sifre</label>
            <input type="password" id="sifre" name="sifre">
        @endif

        <label for="uzmanlik_id">Uzmanlik</label>
        <select id="uzmanlik_id" name="uzmanlik_id">
            @foreach ($uzmanliklar as $u)
                <option value="{{ $u->id }}" @selected(old('uzmanlik_id', $doktor->uzmanlik_id) == $u->id)>
                    {{ $u->uzmanlik_adi }}
                </option>
            @endforeach
        </select>

        <label for="unvan">Unvan</label>
        <input type="text" id="unvan" name="unvan" maxlength="30" value="{{ old('unvan', $doktor->unvan) }}">

        <label for="oda_no">Oda No</label>
        <input type="text" id="oda_no" name="oda_no" maxlength="10" value="{{ old('oda_no', $doktor->oda_no) }}">

        <label for="telefon">Telefon</label>
        <input type="text" id="telefon" name="telefon" maxlength="20" value="{{ old('telefon', $doktor->telefon) }}">

        <button type="submit">Kaydet</button>
        <a href="{{ route('admin.doktorlar.index') }}" style="margin-left:12px">Vazgec</a>
    </form>
@endsection