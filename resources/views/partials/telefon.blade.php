@php
    $secili = old('ulke_kodu');
    $numara = old('telefon');
    if ($secili === null && preg_match('/^(\+\d+) (\d{10})$/', $deger ?? '', $m)) {
        $secili = $m[1];
        $numara = $m[2];
    }
    $secili = $secili ?? '+90';
@endphp
<div style="display:flex; gap:10px;">
    <select name="ulke_kodu" aria-label="Ülke kodu" style="width:auto; flex:none; max-width:230px;">
        @foreach (\App\Support\Telefon::KODLAR as $kod => $ad)
            <option value="{{ $kod }}" @selected($secili === $kod)>{{ $ad }}</option>
        @endforeach
    </select>
    <input type="text" id="telefon" name="telefon" inputmode="numeric" maxlength="10"
           pattern="[1-9][0-9]{9}" placeholder="5XX XXX XXXX" autocomplete="off"
           value="{{ $numara }}"
           oninput="this.value = this.value.replace(/\D/g,'').replace(/^0+/,'')">
</div>
<small style="color:#64748b">Başında 0 olmadan 10 hane (örn. 5321234567)</small>