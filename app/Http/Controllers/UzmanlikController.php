<?php

namespace App\Http\Controllers;

use App\Models\Uzmanlik;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class UzmanlikController extends Controller
{
    public function index()
    {
        $uzmanliklar = Uzmanlik::withCount('doktorlar')->orderBy('uzmanlik_adi')->get();
        return view('admin.uzmanliklar.index', compact('uzmanliklar'));
    }

    public function create()
    {
        return view('admin.uzmanliklar.form', ['uzmanlik' => new Uzmanlik()]);
    }

    public function store(Request $request)
    {
        $veri = $request->validate([
            'uzmanlik_adi' => ['required', 'string', 'max:80', 'unique:uzmanliklar,uzmanlik_adi'],
            'aciklama'     => ['nullable', 'string', 'max:500'],
        ], [
            'uzmanlik_adi.required' => 'Uzmanlik adi zorunludur.',
            'uzmanlik_adi.unique'   => 'Bu uzmanlik zaten kayitli.',
        ]);

        Uzmanlik::create($veri);

        return redirect()->route('admin.uzmanliklar.index')->with('basari', 'Uzmanlik eklendi.');
    }

    public function edit(Uzmanlik $uzmanlik)
    {
        return view('admin.uzmanliklar.form', compact('uzmanlik'));
    }

    public function update(Request $request, Uzmanlik $uzmanlik)
    {
        $veri = $request->validate([
            'uzmanlik_adi' => ['required', 'string', 'max:80', 'unique:uzmanliklar,uzmanlik_adi,' . $uzmanlik->id],
            'aciklama'     => ['nullable', 'string', 'max:500'],
        ], [
            'uzmanlik_adi.required' => 'Uzmanlik adi zorunludur.',
            'uzmanlik_adi.unique'   => 'Bu uzmanlik zaten kayitli.',
        ]);

        $uzmanlik->update($veri);

        return redirect()->route('admin.uzmanliklar.index')->with('basari', 'Uzmanlik guncellendi.');
    }

    public function destroy(Uzmanlik $uzmanlik)
    {
        try {
            $uzmanlik->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['silme' => 'Bu uzmanligin doktorlari var, silinemez.']);
        }

        return redirect()->route('admin.uzmanliklar.index')->with('basari', 'Uzmanlik silindi.');
    }
}