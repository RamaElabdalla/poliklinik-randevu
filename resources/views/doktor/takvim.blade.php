@extends('layouts.app')

@section('baslik', 'Calisma Takvimi')
@section('sinif', 'genis')

@section('icerik')
    <h2>Calisma Takvimim ve Izinler</h2>
    <p><a href="{{ route('panel') }}">&larr; Panele don</a></p>

    @php($gunler = ['Pazar', 'Pazartesi', 'Sali', 'Carsamba', 'Persembe', 'Cuma', 'Cumartesi'])

    <h3>Haftalik Calisma Saatleri</h3>
    <table>
        <thead><tr><th>Gun</th><th>Baslangic</th><th>Bitis</th><th>Randevu Suresi</th><th>Islem</th></tr></thead>
        <tbody>
            @forelse ($haftalik as $t)
                <tr>
                    <td>{{ $gunler[$t->haftanin_gunu] }}</td>
                    <td>{{ substr($t->baslangic_saati, 0, 5) }}</td>
                    <td>{{ substr($t->bitis_saati, 0, 5) }}</td>
                    <td>{{ $t->randevu_suresi_dk }} dk</td>
                    <td>
                        <form method="POST" action="{{ route('doktor.takvim-sil', $t) }}" onsubmit="return confirm('Silinsin mi?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="margin:0;padding:4px 10px;background:#b91c1c">Sil</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Kayit yok.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h4>Calisma saati ekle</h4>
    <form method="POST" action="{{ route('doktor.calisma-ekle') }}">
        @csrf
        <label for="haftanin_gunu">Gun</label>
        <select id="haftanin_gunu" name="haftanin_gunu">
            @foreach ($gunler as $i => $ad)
                <option value="{{ $i }}">{{ $ad }}</option>
            @endforeach
        </select>
        <label for="baslangic_saati">Baslangic saati</label>
        <input type="time" id="baslangic_saati" name="baslangic_saati" value="09:00">
        <label for="bitis_saati">Bitis saati</label>
        <input type="time" id="bitis_saati" name="bitis_saati" value="12:00">
        <label for="randevu_suresi_dk">Randevu suresi (dk)</label>
        <select id="randevu_suresi_dk" name="randevu_suresi_dk">
            @foreach ([10, 15, 20, 30] as $dk)
                <option value="{{ $dk }}" @selected($dk == 15)>{{ $dk }}</option>
            @endforeach
        </select>
        <button type="submit">Ekle</button>
    </form>

    <h3 style="margin-top:28px">Izin Gunleri</h3>
    <table>
        <thead><tr><th>Tarih</th><th>Islem</th></tr></thead>
        <tbody>
            @forelse ($izinler as $t)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($t->izin_tarihi)->format('d.m.Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('doktor.takvim-sil', $t) }}" onsubmit="return confirm('Silinsin mi?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="margin:0;padding:4px 10px;background:#b91c1c">Sil</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="2">Izin yok.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h4>Izin gunu ekle</h4>
    <form method="POST" action="{{ route('doktor.izin-ekle') }}">
        @csrf
        <label for="izin_tarihi">Tarih</label>
        <input type="date" id="izin_tarihi" name="izin_tarihi" min="{{ now()->toDateString() }}">
        <button type="submit">Izin Ekle</button>
    </form>
@endsection