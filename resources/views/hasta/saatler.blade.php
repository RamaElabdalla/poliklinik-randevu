@extends('layouts.app')

@section('baslik', 'Bos Saatler')

@section('icerik')
    <h2>Bos Saatler</h2>
    <p><a href="{{ route('hasta.randevu-al', ['uzmanlik_id' => $doktor->uzmanlik_id]) }}">&larr; Geri</a></p>

    <p>
        <strong>{{ $doktor->unvan }} {{ $doktor->kullanici->ad_soyad }}</strong>
        ({{ $doktor->uzmanlik->uzmanlik_adi }}, Oda {{ $doktor->oda_no }})<br>
        Tarih: <strong>{{ $tarih->format('d.m.Y') }}</strong>
    </p>

    @if ($izinli)
        <p>Doktor bu tarihte izinli. Lutfen baska bir gun secin.</p>
    @elseif (count($saatler) === 0)
        <p>Bu tarihte bos saat yok.</p>
    @else
        <p>Bir saat secin:</p>
        @foreach ($saatler as $s)
            <form method="POST" action="{{ route('hasta.randevu-kaydet') }}" style="display:inline">
                @csrf
                <input type="hidden" name="doktor_id" value="{{ $doktor->id }}">
                <input type="hidden" name="tarih" value="{{ $tarih->toDateString() }}">
                <input type="hidden" name="saat" value="{{ $s }}">
                <button type="submit" style="margin:4px;padding:8px 14px">{{ $s }}</button>
            </form>
        @endforeach
    @endif
@endsection