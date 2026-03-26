<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tindakan;

class TindakanController extends Controller
{
    public function index()
    {
        $data= Tindakan::all();
        return view('tindakan.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_tindakan' => 'required|string|max:100',
            'biaya' => 'required|numeric',
        ]);

        Tindakan::create($request->all());
        return back()->with('success', 'Tindakan berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $tindakan = Tindakan::findOrFail($id);
        $tindakan->delete();
        return redirect()->route('tindakan.index')->with('success', 'Tindakan berhasil dihapus.');
    }
}
