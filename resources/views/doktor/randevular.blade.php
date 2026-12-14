@extends('layouts.app')

@section('baslik', 'Doktor Randevulari')
@section('sinif', 'genis')

@section('icerik')
    <h2>Randevularim (Doktor)</h2>
    <p><a href="{{ route('panel') }}">&larr; Panele don</a></p>

    <table>
        <thead>
            <tr>
                <th>Tarih</th>
                <th>Saat</th>
                <th>Hasta</th>
                <th>Durum</th>
                <th>Durum Degistir</th>
                <th>Notlar</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($randevular as $r)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($r->randevu_tarihi)->format('d.m.Y') }}</td>
                    <td>{{ substr($r->randevu_saati, 0, 5) }}</td>
                    <td>{{ $r->hasta->ad_soyad }}</td>
                    <td>{{ $r->durum }}</td>
                    <td>
                        @foreach (['onaylandi' => 'Onayla', 'tamamlandi' => 'Tamamla', 'iptal' => 'Iptal'] as $deger => $etiket)
                            @if ($r->durum !== $deger)
                                <form method="POST" action="{{ route('doktor.durum', $r) }}" style="display:inline">
                                    @csrf
                                    <input type="hidden" name="durum" value="{{ $deger }}">
                                    <button type="submit" style="margin:2px;padding:4px 8px">{{ $etiket }}</button>
                                </form>
                            @endif
                        @endforeach
                    </td>
                    <td>
                        @foreach ($r->notlar as $n)
                            <div>- {{ $n->not_metni }}</div>
                        @endforeach
                        <form method="POST" action="{{ route('doktor.not', $r) }}">
                            @csrf
                            <input type="text" name="not_metni" placeholder="Not yaz" maxlength="1000">
                            <button type="submit" style="margin-top:6px;padding:4px 8px">Ekle</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Randevu yok.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection