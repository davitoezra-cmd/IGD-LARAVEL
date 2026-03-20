<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RekamObatController extends Controller
{
    public function index()
    {
        $data= RekamObat::all();
        return view('rekam_obat.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_registrasi' => 'required|exists:registrasis,id_registrasi',
            'id_obat' => 'required|exists:obats,id_obat',
            'tanggal_obat' => 'required|date',
        ]);

        RekamObat::create($request->all());
        return back()->with('success', 'Rekam Obat berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $rekamObat = RekamObat::findOrFail($id);
        $rekamObat->delete();
        return redirect()->route('rekam_obat.index')->with('success', 'Rekam Obat berhasil dihapus.');
    }
}
