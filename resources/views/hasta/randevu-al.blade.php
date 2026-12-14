@extends('layouts.app')

@section('baslik', 'Randevu Al')

@section('icerik')
    <h2>Randevu Al</h2>
    <p><a href="{{ route('panel') }}">&larr; Panele don</a></p>

    <form method="GET" action="{{ route('hasta.randevu-al') }}">
        <label for="uzmanlik_id">1. Uzmanlik secin</label>
        <select id="uzmanlik_id" name="uzmanlik_id" onchange="this.form.submit()">
            <option value="">-- Secin --</option>
            @foreach ($uzmanliklar as $u)
                <option value="{{ $u->id }}" @selected(request('uzmanlik_id') == $u->id)>{{ $u->uzmanlik_adi }}</option>
            @endforeach
        </select>
        <noscript><button type="submit">Doktorlari Goster</button></noscript>
    </form>

    @if ($doktorlar->isNotEmpty())
        <form method="GET" action="{{ route('hasta.saatler') }}">
            <label for="doktor_id">2. Doktor secin</label>
            <select id="doktor_id" name="doktor_id">
                @foreach ($doktorlar as $d)
                    <option value="{{ $d->id }}">{{ $d->unvan }} {{ $d->kullanici->ad_soyad }} (Oda {{ $d->oda_no }})</option>
                @endforeach
            </select>

            <label for="tarih">3. Tarih secin</label>
            <input type="date" id="tarih" name="tarih" min="{{ now()->toDateString() }}" value="{{ now()->addDay()->toDateString() }}">

            <button type="submit">Bos Saatleri Goster</button>
        </form>
    @elseif (request('uzmanlik_id'))
        <p>Bu uzmanlikta doktor yok.</p>
    @endif
@endsection
