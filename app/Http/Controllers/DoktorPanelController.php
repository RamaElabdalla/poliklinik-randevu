<?php

namespace App\Http\Controllers;

use App\Models\Randevu;
use App\Models\RandevuNotu;
use Illuminate\Http\Request;

class DoktorPanelController extends Controller
{
    private function doktorId(): int
    {
        $doktor = auth()->user()->doktor;
        abort_if(!$doktor, 403, 'Doktor profili bulunamadi.');
        return $doktor->id;
    }

    public function index()
    {
        $randevular = Randevu::with(['hasta', 'notlar'])
            ->where('doktor_id', $this->doktorId())
            ->orderBy('randevu_tarihi')
            ->orderBy('randevu_saati')
            ->get();

        return view('doktor.randevular', compact('randevular'));
    }

    public function durum(Request $request, Randevu $randevu)
    {
        // Doktor sadece kendi randevusunu degistirebilir
        abort_unless($randevu->doktor_id === $this->doktorId(), 403);

        $veri = $request->validate([
            'durum' => ['required', 'in:onaylandi,tamamlandi,iptal'],
        ]);

        $randevu->update(['durum' => $veri['durum']]);

        return back()->with('basari', 'Randevu durumu guncellendi.');
    }

    public function notEkle(Request $request, Randevu $randevu)
    {
        abort_unless($randevu->doktor_id === $this->doktorId(), 403);

        $veri = $request->validate([
            'not_metni' => ['required', 'string', 'max:1000'],
        ], [
            'not_metni.required' => 'Not bos olamaz.',
        ]);

        RandevuNotu::create([
            'randevu_id' => $randevu->id,
            'not_metni'  => $veri['not_metni'],
        ]);

        return back()->with('basari', 'Not eklendi.');
    }
}