@extends('layouts.app')

@section('baslik', 'Randevu Al')
@section('sinif', 'genis')

@section('icerik')
    <a class="geri" href="{{ route('panel') }}">← Ana Sayfaya Dön</a>
    <h2>📅 Randevu Al</h2>
    <p style="color:#64748b">Önce uzmanlık alanını, sonra doktoru ve tarihi seçin.</p>

    <form method="GET" action="{{ route('hasta.randevu-al') }}">
        <label for="uzmanlik_id">1. Uzmanlık alanı</label>
        <select id="uzmanlik_id" name="uzmanlik_id" onchange="this.form.submit()">
            <option value="">— Seçiniz —</option>
            @foreach ($uzmanliklar as $u)
                <option value="{{ $u->id }}" @selected(request('uzmanlik_id') == $u->id)>{{ $u->uzmanlik_adi }}</option>
            @endforeach
        </select>
    </form>

    @if ($doktorlar->isNotEmpty())
        <form method="GET" action="{{ route('hasta.saatler') }}">
            <label>2. Doktor seçin</label>
            <div class="dr-liste">
                @foreach ($doktorlar as $d)
                    <label class="dr-kart">
                        <input type="radio" name="doktor_id" value="{{ $d->id }}" required @checked($loop->first)>
                        <span class="icerik">
                            @include('partials.doktor-avatar', ['d' => $d])
                            <span>
                                <b>{{ $d->unvan }} {{ $d->kullanici->ad_soyad }}</b>
                                <small>🏥 Oda {{ $d->oda_no }} · ☎ {{ $d->telefon }}</small>
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>

            <label for="tarih">3. Tarih seçin (gün.ay.yıl)</label>
            <input type="text" id="tarih" name="tarih" class="tarih" value="{{ now()->addDay()->toDateString() }}" required>

            <button type="submit">🔍 Boş Saatleri Göster</button>
        </form>
    @elseif (request('uzmanlik_id'))
        <p>Bu uzmanlık alanında doktor bulunmuyor.</p>
    @endif
@endsection