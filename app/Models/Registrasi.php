<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registrasi extends Model
{
    protected $table = 'registrasis';
    protected $primaryKey = 'id_registrasi';
    protected $fillable = ['id_pasien', 'id_petugas', 'tanggal_registrasi'];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'id_pasien', 'id_pasien');
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }
    public function triase()
    {
        return $this->hasOne(Triase::class, 'id_registrasi', 'id_registrasi');
    }

    public function antrian()
    {
        return $this->hasOne(Antrian::class, 'id_registrasi', 'id_registrasi');
    }

    public function statusPasien()
    {
        return $this->hasMany(StatusPasien::class, 'id_registrasi', 'id_registrasi');
    }

    public function rekamTindakan()
    {
        return $this->hasMany(RekamTindakan::class, 'id_registrasi', 'id_registrasi');
    }
    
    public function disposisi()
    {
        return $this->hasOne(Disposisi::class, 'id_registrasi', 'id_registrasi');
    }

    public function rekamObats()
    {
        return $this->hasMany(RekamObat::class, 'id_registrasi', 'id_registrasi');
    }
}
