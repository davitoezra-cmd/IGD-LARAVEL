<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegistrasiController extends Controller
{
    public function index()
    {
        $data= Registrasi::all();
        return view('registrasi.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pasien' => 'required|exists:pasiens,id_pasien',
            'id_petugas' => 'required|exists:petugas,id_petugas',
            'tanggal_registrasi' => 'required|date',

            //triase
            'keluhan' => 'required|string',
            'prioritas' => 'required|in:P1,P2,P3,P4',
            'tekanan_darah' => 'required|string|max:10',
            'suhu' => 'required|numeric|min:30|max:45',
        ]);

        $reg = Registrasi::create([
            'id_pasien' => $request->id_pasien,
            'id_petugas' => $request->id_petugas,
            'tanggal_registrasi' => now()
        ]);

        Triase::create([
            'id_registrasi' => $reg->id_registrasi,
            'keluhan' => $request->keluhan,
            'prioritas' => $request->prioritas,
            'tekanan_darah' => $request->tekanan_darah,
            'suhu' => $request->suhu
        ]);

       
        return redirect()->route('registrasi.index')->with('success', 'Registrasi berhasil ditambahkan.');
    }

    public function destroy($id)
    {
       $data = Registrasi::findOrFail($id);
       if ($data->triase) {
           $data->triase()->delete();
       }
       return back()->with('success', 'Data berhasil dihapus.');
    }
}