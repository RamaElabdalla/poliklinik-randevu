<?php

namespace App\Http\Controllers;

use App\Models\DoktorTakvimi;
use Illuminate\Http\Request;

class TakvimController extends Controller
{
    private function doktor()
    {
        $doktor = auth()->user()->doktor;
        abort_if(!$doktor, 403, 'Doktor profili bulunamadi.');
        return $doktor;
    }

    public function index()
    {
        $doktor = $this->doktor();
        $haftalik = $doktor->takvimler()->where('izin_mi', false)->orderBy('haftanin_gunu')->get();
        $izinler = $doktor->takvimler()->where('izin_mi', true)->orderBy('izin_tarihi')->get();
        return view('doktor.takvim', compact('haftalik', 'izinler'));
    }

    public function calismaEkle(Request $request)
    {
        $veri = $request->validate([
            'haftanin_gunu'     => ['required', 'integer', 'between:0,6'],
            'baslangic_saati'   => ['required', 'date_format:H:i'],
            'bitis_saati'       => ['required', 'date_format:H:i', 'after:baslangic_saati'],
            'randevu_suresi_dk' => ['required', 'integer', 'in:10,15,20,30'],
        ], [
            'bitis_saati.after' => 'Bitis saati baslangictan sonra olmali.',
        ]);

        $this->doktor()->takvimler()->create($veri + ['izin_mi' => false]);

        return back()->with('basari', 'Calisma saati eklendi.');
    }

    public function izinEkle(Request $request)
    {
        $veri = $request->validate([
            'izin_tarihi' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $this->doktor()->takvimler()->create([
            'izin_tarihi' => $veri['izin_tarihi'],
            'izin_mi'     => true,
        ]);

        return back()->with('basari', 'Izin gunu eklendi.');
    }

    public function sil(DoktorTakvimi $takvim)
    {
        abort_unless($takvim->doktor_id === $this->doktor()->id, 403);
        $takvim->delete();
        return back()->with('basari', 'Kayit silindi.');
    }
}