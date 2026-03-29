<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Disposisi;
use App\Models\Registrasi;

class DisposisiController extends Controller
{
    public function index()
    {
        $data = \App\Models\Disposisi::with('registrasi.pasien')->get();
        $registrasi = \App\Models\Registrasi::with('pasien')->get(); // agar bisa dropdown
        return view('disposisi.index', compact('data', 'registrasi'));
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
