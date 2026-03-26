<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registrasi;
use App\Models\Pasien;
use App\Models\Petugas;
use App\Models\Triase;

class RegistrasiController extends Controller
{
    public function index()
    {
       
        $data = Registrasi::with(['pasien', 'triase'])->get();
        

        $pasiens = Pasien::all(); 

        $petugas = Petugas::all();

        
        return view('registrasi.index', compact('data', 'pasiens', 'petugas'));
    }

    public function store(Request $request)
    {

    $request->validate([
        'id_pasien' => 'required|exists:pasiens,id_pasien',
        'id_petugas' => 'required|exists:petugas,id_petugas',
        'tanggal_registrasi' => 'required', 
        'keluhan' => 'required|string',
        'prioritas' => 'required|in:P1,P2,P3,P4',
        'tekanan_darah' => 'required|string',
        'suhu' => 'required|numeric|min:30|max:45',
    ]);

    // 1. untuk menghitung berapa pasien yang datang
    $jumlahPasien = Registrasi::whereDate('tanggal_masuk', date('Y-m-d'))->count();

// 2. untuk membuat nomor antrian(ditambah 1)
    $nomorUrut = $jumlahPasien + 1;

// 3.untuk menggabungkan jadi format antrean (Contoh: A-001)
    $nomorAntrean = "A-" . str_pad($nomorUrut, 3, '0', STR_PAD_LEFT);
    
    $reg = Registrasi::create([
        'id_pasien'     => $request->id_pasien,
        'id_petugas'    => $request->id_petugas,
        'tanggal_masuk' => $request->tanggal_registrasi, 
        'nomor_antrian' => $nomorAntrean,                 
        'status'        => 'Antre',                      
    ]);

    
    Triase::create([
        'id_registrasi'  => $reg->id_registrasi,
        'keluhan'        => $request->keluhan,
        'prioritas'      => $request->prioritas,
        'tekanan_darah'  => $request->tekanan_darah,
        'suhu'           => $request->suhu
    ]);

    return redirect()->route('rekam_tindakan.index')->with('success', 'Registrasi Berhasil! No Antrean: ' . $nomorAntrean);
}

    public function destroy($id)
    {
       $data = Registrasi::findOrFail($id);
       if ($data->triase) {
           $data->triase()->delete();
       }
       $data->delete();
       return back()->with('success', 'Data berhasil dihapus.');
    }
}