<?php

namespace App\Http\Controllers;

use App\Models\Doktor;
use App\Models\Randevu;
use App\Models\Uzmanlik;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class RandevuController extends Controller
{
    // Hastanin gecmis ve gelecek randevulari
    public function index()
    {
        $randevular = Randevu::with(['doktor.kullanici', 'doktor.uzmanlik', 'notlar'])
            ->where('hasta_id', auth()->id())
            ->orderByDesc('randevu_tarihi')
            ->orderByDesc('randevu_saati')
            ->get();

        return view('hasta.randevular', compact('randevular'));
    }

    // 1. adim: uzmanlik ve doktor secimi
    public function create(Request $request)
    {
        $uzmanliklar = Uzmanlik::orderBy('uzmanlik_adi')->get();
        $doktorlar = collect();

        if ($request->filled('uzmanlik_id')) {
            $doktorlar = Doktor::with('kullanici')
                ->where('uzmanlik_id', $request->uzmanlik_id)
                ->get();
        }

        return view('hasta.randevu-al', compact('uzmanliklar', 'doktorlar'));
    }

    // 2. adim: secilen doktor ve tarih icin bos saatler
    public function saatler(Request $request)
    {
        $veri = $request->validate([
            'doktor_id' => ['required', 'exists:doktorlar,id'],
            'tarih'     => ['required', 'date', 'after_or_equal:today'],
        ]);

        $doktor = Doktor::with(['kullanici', 'uzmanlik'])->findOrFail($veri['doktor_id']);
        $tarih = Carbon::parse($veri['tarih']);

        // Izin gunu mu?
        $izinli = $doktor->takvimler()
            ->where('izin_mi', true)
            ->whereDate('izin_tarihi', $tarih->toDateString())
            ->exists();

        $saatler = [];

        if (!$izinli) {
            // Carbon: 0 = Pazar ... 6 = Cumartesi (tablodaki haftanin_gunu ile ayni)
            $calisma = $doktor->takvimler()
                ->where('izin_mi', false)
                ->where('haftanin_gunu', $tarih->dayOfWeek)
                ->get();

            // Iptal olmayan, dolu saatler
            $dolu = Randevu::where('doktor_id', $doktor->id)
                ->whereDate('randevu_tarihi', $tarih->toDateString())
                ->where('durum', '<>', 'iptal')
                ->pluck('randevu_saati')
                ->map(fn ($s) => substr($s, 0, 5))
                ->all();

            foreach ($calisma as $c) {
                $baslangic = Carbon::parse($c->baslangic_saati);
                $bitis = Carbon::parse($c->bitis_saati);
                while ($baslangic->lt($bitis)) {
                    $s = $baslangic->format('H:i');
                    $gecmis = $tarih->isToday() && $baslangic->format('H:i') <= now()->format('H:i');
                    if (!in_array($s, $dolu, true) && !$gecmis) {
                        $saatler[] = $s;
                    }
                    $baslangic->addMinutes($c->randevu_suresi_dk);
                }
            }
        }

        return view('hasta.saatler', [
            'doktor'  => $doktor,
            'tarih'   => $tarih,
            'saatler' => $saatler,
            'izinli'  => $izinli,
        ]);
    }

    // 3. adim: randevuyu kaydet (cakisma veritabani tarafindan engellenir)
    public function store(Request $request)
    {
        $veri = $request->validate([
            'doktor_id' => ['required', 'exists:doktorlar,id'],
            'tarih'     => ['required', 'date', 'after_or_equal:today'],
            'saat'      => ['required', 'date_format:H:i'],
        ]);

        try {
            Randevu::create([
                'hasta_id'       => auth()->id(),
                'doktor_id'      => $veri['doktor_id'],
                'randevu_tarihi' => $veri['tarih'],
                'randevu_saati'  => $veri['saat'],
                'durum'          => 'beklemede',
            ]);
        } catch (QueryException $e) {
            // 23505 = unique_violation (ayni doktor, tarih, saat)
            if ($e->getCode() === '23505') {
                return redirect()->route('hasta.randevu-al')
                    ->withErrors(['saat' => 'Bu saat az once doldu, lutfen baska saat secin.']);
            }
            throw $e;
        }

        return redirect()->route('hasta.randevular')->with('basari', 'Randevunuz olusturuldu (beklemede).');
    }

    // Hasta kendi randevusunu iptal eder
    public function iptal(Randevu $randevu)
    {
        abort_unless($randevu->hasta_id === auth()->id(), 403);

        if (in_array($randevu->durum, ['beklemede', 'onaylandi'], true)) {
            $randevu->update(['durum' => 'iptal']);
        }

        return back()->with('basari', 'Randevu iptal edildi.');
    }
}