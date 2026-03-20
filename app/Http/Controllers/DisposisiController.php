<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DisposisiController extends Controller
{
    public function index()
    {
        $data= Disposisi::all();
        return view('disposisi.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_registrasi' => 'required|exists:registrasis,id_registrasi',
             'jenis_disposisi' => 'required|in:rujuk,rawat_inap,rawat_jalan',    
        ]);

        Disposisi::create($request->all());
        return back()->with('success', 'Disposisi berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $disposisi = Disposisi::findOrFail($id);
        $disposisi->delete();
        return redirect()->route('disposisi.index')->with('success', 'Disposisi berhasil dihapus.');
    }
}
