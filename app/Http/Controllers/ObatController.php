<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;
class ObatController extends Controller
{
    public function index()
    {
        $data= Obat::all();
        return view('obat.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:100',
           
        ]);

        Obat::create($request->all());
        return back()->with('success', 'Obat berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $obat = Obat::findOrFail($id);
        $obat->delete();
        return redirect()->route('obat.index')->with('success', 'Obat berhasil dihapus.');
    }
}
