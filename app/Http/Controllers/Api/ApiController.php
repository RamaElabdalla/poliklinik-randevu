<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doktor;
use App\Models\Randevu;
use App\Models\Uzmanlik;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ApiController extends Controller
{
    // POST /api/giris -> token verir
    public function giris(Request $request)
    {
        $veri = $request->validate([
            'tc_no' => ['required', 'digits:11'],
            'sifre' => ['required'],
        ]);

        $kullanici = User::where('tc_no', $veri['tc_no'])->first();

        if (!$kullanici || !Hash::check($veri['sifre'], $kullanici->sifre)) {
            return response()->json(['mesaj' => 'TC no veya sifre hatali.'], 401);
        }

        return response()->json([
            'token' => $kullanici->createToken('api')->plainTextToken,
            'rol'   => $kullanici->rol,
        ], 200);
    }

    // GET /api/uzmanliklar
    public function uzmanliklar()
    {
        return response()->json(
            Uzmanlik::orderBy('uzmanlik_adi')->get(['id', 'uzmanlik_adi', 'aciklama']),
            200
        );
    }

    // GET /api/doktorlar?uzmanlik_id=1
    public function doktorlar(Request $request)
    {
        $sorgu = Doktor::with(['kullanici:id,ad_soyad', 'uzmanlik:id,uzmanlik_adi']);

        if ($request->filled('uzmanlik_id')) {
            $sorgu->where('uzmanlik_id', $request->uzmanlik_id);
        }

        return response()->json($sorgu->get(), 200);
    }

    // GET /api/doktorlar/{id}/bos-saatler?tarih=2026-12-21
    public function bosSaatler(Request $request, int $id)
    {
        $doktor = Doktor::find($id);
        if (!$doktor) {
            return response()->json(['mesaj' => 'Doktor bulunamadi.'], 404);
        }

        $veri = $request->validate([
            'tarih' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $tarih = Carbon::parse($veri['tarih']);

        return response()->json([
            'doktor_id' => $doktor->id,
            'tarih'     => $tarih->toDateString(),
            'saatler'   => $this->bosSaatListesi($doktor, $tarih),
        ], 200);
    }

    // GET /api/randevular (rolune gore kendi randevulari)
    public function randevular(Request $request)
    {
        $k = $request->user();
        $sorgu = Randevu::with(['hasta:id,ad_soyad', 'doktor.kullanici:id,ad_soyad', 'notlar']);

        if ($k->rol === 'hasta') {
            $sorgu->where('hasta_id', $k->id);
        } elseif ($k->rol === 'doktor') {
            $sorgu->where('doktor_id', optional($k->doktor)->id);
        }

        return response()->json($sorgu->orderBy('randevu_tarihi')->orderBy('randevu_saati')->get(), 200);
    }

    // POST /api/randevular -> 201 / 409 / 422
    public function store(Request $request)
    {
        $k = $request->user();
        if ($k->rol !== 'hasta') {
            return response()->json(['mesaj' => 'Sadece hastalar randevu alabilir.'], 403);
        }

        $veri = $request->validate([
            'doktor_id' => ['required', 'exists:doktorlar,id'],
            'tarih'     => ['required', 'date', 'after_or_equal:today'],
            'saat'      => ['required', 'date_format:H:i'],
        ]);

        $doktor = Doktor::findOrFail($veri['doktor_id']);
        $tarih = Carbon::parse($veri['tarih']);

        $dolu = Randevu::where('doktor_id', $doktor->id)
            ->whereDate('randevu_tarihi', $tarih->toDateString())
            ->where('durum', '<>', 'iptal')
            ->whereTime('randevu_saati', $veri['saat'])
            ->exists();

        if ($dolu) {
            return response()->json(['mesaj' => 'Bu saat dolu.'], 409);
        }

        if (!in_array($veri['saat'], $this->bosSaatListesi($doktor, $tarih), true)) {
            return response()->json(['mesaj' => 'Bu saat doktorun calisma takviminde uygun degil.'], 422);
        }

        try {
            $randevu = Randevu::create([
                'hasta_id'       => $k->id,
                'doktor_id'      => $doktor->id,
                'randevu_tarihi' => $tarih->toDateString(),
                'randevu_saati'  => $veri['saat'],
                'durum'          => 'beklemede',
            ]);
        } catch (QueryException $e) {
            // Es zamanli istekte veritabani unique index'i devreye girer
            if ($e->getCode() === '23505') {
                return response()->json(['mesaj' => 'Bu saat az once doldu.'], 409);
            }
            throw $e;
        }

        return response()->json($randevu, 201);
    }

    // PATCH /api/randevular/{id} -> durum guncelle
    public function guncelle(Request $request, int $id)
    {
        $randevu = Randevu::find($id);
        if (!$randevu) {
            return response()->json(['mesaj' => 'Randevu bulunamadi.'], 404);
        }

        $k = $request->user();
        $veri = $request->validate([
            'durum' => ['required', 'in:onaylandi,tamamlandi,iptal'],
        ]);

        if ($k->rol === 'hasta') {
            if ($randevu->hasta_id !== $k->id || $veri['durum'] !== 'iptal') {
                return response()->json(['mesaj' => 'Yetkiniz yok.'], 403);
            }
        } elseif ($k->rol === 'doktor') {
            if ($randevu->doktor_id !== optional($k->doktor)->id) {
                return response()->json(['mesaj' => 'Yetkiniz yok.'], 403);
            }
        } else {
            return response()->json(['mesaj' => 'Yetkiniz yok.'], 403);
        }

        $randevu->update(['durum' => $veri['durum']]);

        return response()->json($randevu, 200);
    }

    // DELETE /api/randevular/{id} -> hasta kendi randevusunu iptal eder
    public function iptal(Request $request, int $id)
    {
        $randevu = Randevu::find($id);
        if (!$randevu) {
            return response()->json(['mesaj' => 'Randevu bulunamadi.'], 404);
        }

        if ($randevu->hasta_id !== $request->user()->id) {
            return response()->json(['mesaj' => 'Yetkiniz yok.'], 403);
        }

        $randevu->update(['durum' => 'iptal']);

        return response()->json(['mesaj' => 'Randevu iptal edildi.'], 200);
    }

    private function bosSaatListesi(Doktor $doktor, Carbon $tarih): array
    {
        $izinli = $doktor->takvimler()
            ->where('izin_mi', true)
            ->whereDate('izin_tarihi', $tarih->toDateString())
            ->exists();

        if ($izinli) {
            return [];
        }

        $calisma = $doktor->takvimler()
            ->where('izin_mi', false)
            ->where('haftanin_gunu', $tarih->dayOfWeek)
            ->get();

        $dolu = Randevu::where('doktor_id', $doktor->id)
            ->whereDate('randevu_tarihi', $tarih->toDateString())
            ->where('durum', '<>', 'iptal')
            ->pluck('randevu_saati')
            ->map(fn ($s) => substr($s, 0, 5))
            ->all();

        $saatler = [];
        foreach ($calisma as $c) {
            $bas = Carbon::parse($c->baslangic_saati);
            $bit = Carbon::parse($c->bitis_saati);
            while ($bas->lt($bit)) {
                $s = $bas->format('H:i');
                $gecmis = $tarih->isToday() && $s <= now()->format('H:i');
                if (!in_array($s, $dolu, true) && !$gecmis) {
                    $saatler[] = $s;
                }
                $bas->addMinutes($c->randevu_suresi_dk);
            }
        }

        return $saatler;
    }
}