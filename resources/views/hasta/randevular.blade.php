@extends('layouts.app')

@section('baslik', 'Randevularim')
@section('sinif', 'genis')

@section('icerik')
    <h2>Randevularim</h2>
    <p><a href="{{ route('panel') }}">&larr; Panele don</a></p>
    <p><a href="{{ route('hasta.randevu-al') }}"><button type="button">+ Yeni Randevu</button></a></p>

    <table>
        <thead>
            <tr>
                <th>Tarih</th>
                <th>Saat</th>
                <th>Doktor</th>
                <th>Uzmanlik</th>
                <th>Durum</th>
                <th>Doktor Notlari</th>
                <th>Islem</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($randevular as $r)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($r->randevu_tarihi)->format('d.m.Y') }}</td>
                    <td>{{ substr($r->randevu_saati, 0, 5) }}</td>
                    <td>{{ $r->doktor->unvan }} {{ $r->doktor->kullanici->ad_soyad }}</td>
                    <td>{{ $r->doktor->uzmanlik->uzmanlik_adi }}</td>
                    <td>{{ $r->durum }}</td>
                    <td>
                        @foreach ($r->notlar as $n)
                            <div>- {{ $n->not_metni }}</div>
                        @endforeach
                    </td>
                    <td>
                        @if (in_array($r->durum, ['beklemede', 'onaylandi']))
                            <form method="POST" action="{{ route('hasta.randevu-iptal', $r) }}"
                                  onsubmit="return confirm('Randevu iptal edilsin mi?')">
                                @csrf
                                <button type="submit" style="margin:0;padding:4px 10px;background:#b91c1c">Iptal</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Henuz randevunuz yok.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection