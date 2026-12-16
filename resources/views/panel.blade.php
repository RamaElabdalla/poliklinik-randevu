@extends('layouts.app')

@section('baslik', 'Ana Sayfa')
@section('sinif', 'genis')

@section('icerik')
    <div class="karsilama">
        <div>
            <h2>Hoş geldiniz, {{ auth()->user()->ad_soyad }}</h2>
            <p>
                @if (auth()->user()->rol === 'hasta') Size en uygun doktoru bulun, saniyeler içinde randevu alın.
                @elseif (auth()->user()->rol === 'doktor') Randevularınızı yönetin, hasta notlarınızı ekleyin.
                @else Uzmanlık alanlarını ve doktor kadrosunu buradan yönetin.
                @endif
            </p>
        </div>
        <div class="buyuk">🩺</div>
    </div>

    <div class="kartlar">
        @if (auth()->user()->rol === 'hasta')
            <a class="kart" href="{{ route('hasta.randevu-al') }}">
                <div class="ikon">📅</div><b>Randevu Al</b><span>Uzmanlık ve doktor seçip boş saate randevu oluşturun.</span>
            </a>
            <a class="kart" href="{{ route('hasta.randevular') }}">
                <div class="ikon">📋</div><b>Randevularım</b><span>Geçmiş randevularınızı ve doktor notlarını görün.</span>
            </a>
        @elseif (auth()->user()->rol === 'doktor')
            <a class="kart" href="{{ route('doktor.randevular') }}">
                <div class="ikon">🩺</div><b>Randevularım</b><span>Randevuları onaylayın, tamamlayın, not ekleyin.</span>
            </a>
            <a class="kart" href="{{ route('doktor.takvim') }}">
                <div class="ikon">🗓️</div><b>Çalışma Takvimim</b><span>Çalışma saatlerinizi ve izin günlerinizi tanımlayın.</span>
            </a>
        @else
            <a class="kart" href="{{ route('admin.uzmanliklar.index') }}">
                <div class="ikon">🏥</div><b>Uzmanlıklar</b><span>Poliklinik uzmanlık alanlarını yönetin.</span>
            </a>
            <a class="kart" href="{{ route('admin.doktorlar.index') }}">
                <div class="ikon">👨‍⚕️</div><b>Doktorlar</b><span>Doktor kadrosunu ekleyin, düzenleyin.</span>
            </a>
        @endif
    </div>
@endsection