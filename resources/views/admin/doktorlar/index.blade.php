@extends('layouts.app')

@section('baslik', 'Doktorlar')
@section('sinif', 'genis')

@section('icerik')
    <h2>Doktorlar</h2>
    <p><a href="{{ route('panel') }}">&larr; Panele don</a></p>
    <p><a href="{{ route('admin.doktorlar.create') }}"><button type="button">+ Yeni Doktor</button></a></p>

    <table>
        <thead>
            <tr>
                <th>Ad Soyad</th>
                <th>Uzmanlik</th>
                <th>Oda</th>
                <th>Telefon</th>
                <th>Islemler</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($doktorlar as $d)
                <tr>
                    <td>{{ $d->unvan }} {{ $d->kullanici->ad_soyad }}</td>
                    <td>{{ $d->uzmanlik->uzmanlik_adi }}</td>
                    <td>{{ $d->oda_no }}</td>
                    <td>{{ $d->telefon }}</td>
                    <td>
                        <a href="{{ route('admin.doktorlar.edit', $d) }}">Duzenle</a>
                        <form method="POST" action="{{ route('admin.doktorlar.destroy', $d) }}" style="display:inline"
                              onsubmit="return confirm('Bu doktor silinsin mi?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="margin:0 0 0 8px;padding:4px 10px;background:#b91c1c">Sil</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Kayit yok.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection