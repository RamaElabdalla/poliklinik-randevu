@extends('layouts.app')

@section('baslik', 'Panel')

@section('icerik')
    <h2>Hos geldiniz, {{ auth()->user()->ad_soyad }}</h2>
    <p>Rolunuz: <strong>{{ auth()->user()->rol }}</strong></p>

    @if (auth()->user()->rol === 'hasta')
        <p>Hasta paneli: randevu alma ekranlari bir sonraki adimda eklenecek.</p>
    @elseif (auth()->user()->rol === 'doktor')
        <p>Doktor paneli: randevu yonetimi bir sonraki adimda eklenecek.</p>
    @else
        <p>Admin paneli: uzmanlik ve doktor yonetimi bir sonraki adimda eklenecek.</p>
    @endif
@endsection