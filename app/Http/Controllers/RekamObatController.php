<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RekamObat;

class RekamObatController extends Controller
{
    public function index()
    {
       // agar bisa menampilkan nama pasien dan obat di view
            $data = RekamObat::with(['registrasi.pasien', 'obat'])->get();
    
    // Ambil data untuk pilihan di Dropdown
             $registrasi = \App\Models\Registrasi::with('pasien')->get();
             $obat = \App\Models\Obat::all();

    return view('rekam_obat.index', compact('data', 'registrasi', 'obat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_registrasi' => 'required|exists:registrasis,id_registrasi',
            'id_obat' => 'required|exists:obats,id_obat',
            'jumlah' => 'required|integer|min:1',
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
