@extends('layouts.app')

@section('baslik', $uzmanlik->exists ? 'Uzmanlik Duzenle' : 'Yeni Uzmanlik')

@section('icerik')
    <h2>{{ $uzmanlik->exists ? 'Uzmanlik Duzenle' : 'Yeni Uzmanlik' }}</h2>

    <form method="POST"
          action="{{ $uzmanlik->exists ? route('admin.uzmanliklar.update', $uzmanlik) : route('admin.uzmanliklar.store') }}">
        @csrf
        @if ($uzmanlik->exists)
            @method('PUT')
        @endif

        <label for="uzmanlik_adi">Uzmanlik Adi</label>
        <input type="text" id="uzmanlik_adi" name="uzmanlik_adi" maxlength="80"
               value="{{ old('uzmanlik_adi', $uzmanlik->uzmanlik_adi) }}">

        <label for="aciklama">Aciklama</label>
        <input type="text" id="aciklama" name="aciklama" maxlength="500"
               value="{{ old('aciklama', $uzmanlik->aciklama) }}">

        <button type="submit">Kaydet</button>
        <a href="{{ route('admin.uzmanliklar.index') }}" style="margin-left:12px">Vazgec</a>
    </form>
@endsection