<?php

namespace App\Http\Controllers;

use App\Models\Doktor;
use App\Models\Uzmanlik;
use App\Models\User;
use App\Support\Telefon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DoktorController extends Controller
{
    public function index()
    {
        $doktorlar = Doktor::with(['kullanici', 'uzmanlik'])->get();
        return view('admin.doktorlar.index', compact('doktorlar'));
    }

    public function create()
    {
        return view('admin.doktorlar.form', [
            'doktor' => new Doktor(),
            'uzmanliklar' => Uzmanlik::orderBy('uzmanlik_adi')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $veri = $request->validate([
            'ad_soyad'    => ['required', 'string', 'max:100'],
            'tc_no'       => ['required', 'digits:11', 'unique:kullanicilar,tc_no'],
            'eposta'      => ['required', 'email', 'max:100', 'unique:kullanicilar,eposta'],
            'sifre'       => ['required', 'string', 'min:6'],
            'uzmanlik_id' => ['required', 'exists:uzmanliklar,id'],
            'unvan'       => ['nullable', 'string', 'max:30'],
            'oda_no'      => ['nullable', 'string', 'max:10'],
        ] + Telefon::kurallar(), Telefon::mesajlar());

        $telefon = Telefon::birlestir($veri['ulke_kodu'], $veri['telefon']);

        // Transaction: kullanıcı ve doktor birlikte oluşur, biri başarısızsa ikisi de geri alınır
        DB::transaction(function () use ($veri, $telefon) {
            $kullanici = User::create([
                'ad_soyad' => $veri['ad_soyad'],
                'tc_no'    => $veri['tc_no'],
                'eposta'   => $veri['eposta'],
                'telefon'  => $telefon,
                'sifre'    => $veri['sifre'],
                'rol'      => 'doktor',
            ]);

            Doktor::create([
                'kullanici_id' => $kullanici->id,
                'uzmanlik_id'  => $veri['uzmanlik_id'],
                'unvan'        => $veri['unvan'] ?? null,
                'oda_no'       => $veri['oda_no'] ?? null,
                'telefon'      => $telefon,
            ]);
        });

        return redirect()->route('admin.doktorlar.index')->with('basari', 'Doktor eklendi.');
    }

    public function edit(Doktor $doktor)
    {
        return view('admin.doktorlar.form', [
            'doktor' => $doktor->load('kullanici'),
            'uzmanliklar' => Uzmanlik::orderBy('uzmanlik_adi')->get(),
        ]);
    }

    public function update(Request $request, Doktor $doktor)
    {
        $veri = $request->validate([
            'uzmanlik_id' => ['required', 'exists:uzmanliklar,id'],
            'unvan'       => ['nullable', 'string', 'max:30'],
            'oda_no'      => ['nullable', 'string', 'max:10'],
        ] + Telefon::kurallar(), Telefon::mesajlar());

        $doktor->update([
            'uzmanlik_id' => $veri['uzmanlik_id'],
            'unvan'       => $veri['unvan'] ?? null,
            'oda_no'      => $veri['oda_no'] ?? null,
            'telefon'     => Telefon::birlestir($veri['ulke_kodu'], $veri['telefon']),
        ]);

        return redirect()->route('admin.doktorlar.index')->with('basari', 'Doktor güncellendi.');
    }

    public function destroy(Doktor $doktor)
    {
        try {
            $doktor->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['silme' => 'Bu doktorun randevuları var, silinemez.']);
        }

        return redirect()->route('admin.doktorlar.index')->with('basari', 'Doktor silindi.');
    }
}