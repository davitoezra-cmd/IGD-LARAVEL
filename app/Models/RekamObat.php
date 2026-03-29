<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekamObat extends Model
{
    protected $table = 'rekam_obats';
    protected $primaryKey = 'id_rekam_obat';
    protected $fillable = ['id_obat', 'id_registrasi', 'jumlah'];

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat', 'id_obat'); 
    
}

    public function registrasi()
    {
        return $this->belongsTo(Registrasi::class, 'id_registrasi', 'id_registrasi'); 
    }
}