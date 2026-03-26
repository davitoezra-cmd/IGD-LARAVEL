<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RekamTindakan;

class RekamTindakanController extends Controller
{
    public function index()
    {
        $data= RekamTindakan::all();
        return view('rekam_tindakan.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_registrasi' => 'required|exists:registrasis,id_registrasi',
            'id_tindakan' => 'required|exists:tindakans,id_tindakan',
            'tanggal_tindakan' => 'required|date',
        ]);

        RekamTindakan::create($request->all());
        return back()->with('success', 'Rekam Tindakan berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $rekamTindakan = RekamTindakan::findOrFail($id);
        $rekamTindakan->delete();
        return redirect()->route('rekam_tindakan.index')->with('success', 'Rekam Tindakan berhasil dihapus.');
    }
}
