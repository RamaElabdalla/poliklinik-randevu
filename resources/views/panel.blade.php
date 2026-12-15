@extends('layouts.app')

@section('baslik', 'Panel')

@section('icerik')
    <h2>Hos geldiniz, {{ auth()->user()->ad_soyad }}</h2>
    <p>Rolunuz: <strong>{{ auth()->user()->rol }}</strong></p>

    @if (auth()->user()->rol === 'hasta')
<p><a href="{{ route('hasta.randevu-al') }}">Randevu Al</a></p>
<p><a href="{{ route('hasta.randevular') }}">Randevularim ve Doktor Notlari</a></p>    @elseif (auth()->user()->rol === 'doktor')
<p><a href="{{ route('doktor.randevular') }}">Randevularim ve Notlar</a></p>
<p><a href="{{ route('doktor.takvim') }}">Calisma Takvimim ve Izinler</a></p>
    @else
<p><a href="{{ route('admin.uzmanliklar.index') }}">Uzmanliklari Yonet</a></p>
<p><a href="{{ route('admin.doktorlar.index') }}">Doktorlari Yonet</a></p>
<p><a href="{{ route('doktor.takvim') }}">Calisma Takvimim ve Izinler</a></p>
@endif
@endsections