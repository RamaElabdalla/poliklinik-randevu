<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class KimlikController extends Controller
{
    public function girisFormu()
    {
        return view('giris');
    }

    public function giris(Request $request)
    {
        $veri = $request->validate([
            'tc_no' => ['required', 'digits:11'],
            'sifre' => ['required'],
        ], [
            'tc_no.required' => 'TC kimlik numarasi zorunludur.',
            'tc_no.digits'   => 'TC kimlik numarasi 11 haneli olmalidir.',
            'sifre.required' => 'Sifre zorunludur.',
        ]);

        $kullanici = User::where('tc_no', $veri['tc_no'])->first();

        if (!$kullanici || !Hash::check($veri['sifre'], $kullanici->sifre)) {
            return back()->withErrors(['tc_no' => 'TC no veya sifre hatali.'])->onlyInput('tc_no');
        }

        Auth::login($kullanici);
        $request->session()->regenerate();

        return redirect()->route('panel');
    }

    public function kayitFormu()
    {
        return view('kayit');
    }

    public function kayit(Request $request)
    {
        $veri = $request->validate([
            'ad_soyad'     => ['required', 'string', 'max:100'],
            'tc_no'        => ['required', 'digits:11', 'unique:kullanicilar,tc_no'],
            'eposta'       => ['required', 'email', 'max:100', 'unique:kullanicilar,eposta'],
            'telefon'      => ['nullable', 'string', 'max:20'],
            'dogum_tarihi' => ['nullable', 'date'],
            'sifre'        => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'required'  => 'Bu alan zorunludur.',
            'digits'    => 'TC kimlik numarasi 11 haneli olmalidir.',
            'unique'    => 'Bu bilgi zaten kayitli.',
            'email'     => 'Gecerli bir e-posta giriniz.',
            'min'       => 'Sifre en az 6 karakter olmalidir.',
            'confirmed' => 'Sifreler uyusmuyor.',
        ]);

        // rol her zaman 'hasta': disaridan rol gonderilemez
        $kullanici = User::create([
            'ad_soyad'     => $veri['ad_soyad'],
            'tc_no'        => $veri['tc_no'],
            'eposta'       => $veri['eposta'],
            'telefon'      => $veri['telefon'] ?? null,
            'dogum_tarihi' => $veri['dogum_tarihi'] ?? null,
            'sifre'        => $veri['sifre'],
            'rol'          => 'hasta',
        ]);

        Auth::login($kullanici);
        $request->session()->regenerate();

        return redirect()->route('panel');
    }

    public function cikis(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('giris');
    }
}