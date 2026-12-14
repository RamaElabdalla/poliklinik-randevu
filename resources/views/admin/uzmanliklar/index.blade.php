@extends('layouts.app')

@section('baslik', 'Uzmanliklar')
@section('sinif', 'genis')

@section('icerik')
    <h2>Uzmanliklar</h2>
    <p><a href="{{ route('panel') }}">&larr; Panele don</a></p>
    <p><a href="{{ route('admin.uzmanliklar.create') }}"><button type="button">+ Yeni Uzmanlik</button></a></p>

    <table>
        <thead>
            <tr>
                <th>Ad</th>
                <th>Aciklama</th>
                <th>Doktor Sayisi</th>
                <th>Islemler</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($uzmanliklar as $u)
                <tr>
                    <td>{{ $u->uzmanlik_adi }}</td>
                    <td>{{ $u->aciklama }}</td>
                    <td>{{ $u->doktorlar_count }}</td>
                    <td>
                        <a href="{{ route('admin.uzmanliklar.edit', $u) }}">Duzenle</a>
                        <form method="POST" action="{{ route('admin.uzmanliklar.destroy', $u) }}" style="display:inline"
                              onsubmit="return confirm('Bu uzmanlik silinsin mi?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="margin:0 0 0 8px;padding:4px 10px;background:#b91c1c">Sil</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Kayit yok.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection