<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekamTindakan extends Model
{
    protected $table = 'rekam_tindakans';
    protected $primaryKey = 'id_rekam';
    protected $fillable = ['id_tindakan', 'id_registrasi','tanggal_tindakan'];
    public function tindakan()
    {
        return $this->belongsTo(Tindakan::class, 'id_tindakan', 'id_tindakan'); 
    }
    public function registrasi()
    {
        return $this->belongsTo(Registrasi::class, 'id_registrasi', 'id_registrasi');
    }
}
