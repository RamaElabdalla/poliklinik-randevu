<?php

namespace App\Http\Controllers;

use App\Models\DoktorTakvimi;
use App\Models\Randevu;
use Illuminate\Http\Request;

class TakvimController extends Controller
{
    private function doktor()
    {
        $doktor = auth()->user()->doktor;
        abort_if(!$doktor, 403, 'Doktor profili bulunamadı.');
        return $doktor;
    }

    public function index()
    {
        $doktor = $this->doktor();
        $haftalik = $doktor->takvimler()->where('izin_mi', false)->orderBy('haftanin_gunu')->orderBy('baslangic_saati')->get();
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
            'bitis_saati.after' => 'Bitiş saati başlangıçtan sonra olmalı.',
        ]);

        // Aynı güne çakışan saat aralığı eklenemez
        $cakisan = $this->doktor()->takvimler()
            ->where('izin_mi', false)
            ->where('haftanin_gunu', $veri['haftanin_gunu'])
            ->where('baslangic_saati', '<', $veri['bitis_saati'])
            ->where('bitis_saati', '>', $veri['baslangic_saati'])
            ->exists();

        if ($cakisan) {
            return back()->withErrors(['haftanin_gunu' => 'Bu gün için çakışan bir çalışma saati zaten var.'])->withInput();
        }

        $this->doktor()->takvimler()->create($veri + ['izin_mi' => false]);

        return back()->with('basari', 'Çalışma saati eklendi.');
    }

    public function izinEkle(Request $request)
    {
        $veri = $request->validate([
            'izin_tarihi' => ['required', 'date', 'after_or_equal:today'],
        ]);

        // O gün aktif randevu varsa izin verilemez
        $aktif = Randevu::where('doktor_id', $this->doktor()->id)
            ->whereDate('randevu_tarihi', $veri['izin_tarihi'])
            ->whereIn('durum', ['beklemede', 'onaylandi'])
            ->count();

        if ($aktif > 0) {
            return back()->withErrors(['izin_tarihi' => "Bu tarihte $aktif aktif randevu var. Önce randevuları iptal edin ya da tamamlayın."])->withInput();
        }

        $this->doktor()->takvimler()->create([
            'izin_tarihi' => $veri['izin_tarihi'],
            'izin_mi'     => true,
        ]);

        return back()->with('basari', 'İzin günü eklendi.');
    }

    public function sil(DoktorTakvimi $takvim)
    {
        $doktor = $this->doktor();
        abort_unless($takvim->doktor_id === $doktor->id, 403);

        // Çalışma saati ise: o güne ait gelecekteki aktif randevu varsa silinemez
        if (!$takvim->izin_mi) {
            $aktif = Randevu::where('doktor_id', $doktor->id)
                ->whereIn('durum', ['beklemede', 'onaylandi'])
                ->whereDate('randevu_tarihi', '>=', now()->toDateString())
                ->whereRaw('EXTRACT(DOW FROM randevu_tarihi) = ?', [$takvim->haftanin_gunu])
                ->whereTime('randevu_saati', '>=', $takvim->baslangic_saati)
                ->whereTime('randevu_saati', '<', $takvim->bitis_saati)
                ->count();

            if ($aktif > 0) {
                return back()->withErrors(['silme' => "Bu çalışma saatinde $aktif aktif randevu var, silinemez. Önce randevuları iptal edin ya da tamamlayın."]);
            }
        }

        $takvim->delete();

        return back()->with('basari', 'Kayıt silindi.');
    }
}