@extends('layouts.app')

@section('baslik', $doktor->exists ? 'Doktor Düzenle' : 'Yeni Doktor')

@section('icerik')
    <a class="geri" href="{{ route('admin.doktorlar.index') }}">← Doktor Listesine Dön</a>
    <h2>{{ $doktor->exists ? '✏️ Doktor Düzenle' : '👨‍⚕️ Yeni Doktor' }}</h2>

    <form method="POST" autocomplete="off"
          action="{{ $doktor->exists ? route('admin.doktorlar.update', $doktor) : route('admin.doktorlar.store') }}">
        @csrf
        @if ($doktor->exists)
            @method('PUT')
            <p><strong>{{ $doktor->kullanici->ad_soyad }}</strong> (TC: {{ $doktor->kullanici->tc_no }})</p>
        @else
            <label for="ad_soyad">Ad Soyad</label>
            <input type="text" id="ad_soyad" name="ad_soyad" value="{{ old('ad_soyad') }}" autocomplete="off">

            <label for="tc_no">TC Kimlik No</label>
            <input type="text" id="tc_no" name="tc_no" maxlength="11" inputmode="numeric" value="{{ old('tc_no') }}" autocomplete="off"
                   oninput="this.value = this.value.replace(/\D/g,'')">

            <label for="eposta">E-posta</label>
            <input type="email" id="eposta" name="eposta" value="{{ old('eposta') }}" autocomplete="off">

            <label for="sifre">Şifre</label>
            <input type="password" id="sifre" name="sifre" autocomplete="new-password">
        @endif

        <label for="uzmanlik_id">Uzmanlık</label>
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
        @include('partials.telefon', ['deger' => $doktor->telefon])

        <button type="submit">💾 Kaydet</button>
        <a href="{{ route('admin.doktorlar.index') }}" style="margin-left:12px">Vazgeç</a>
    </form>
@endsection