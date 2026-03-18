<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusPasien extends Model
{
    protected $table = 'status_pasiens';
    protected $primaryKey = 'id_status_pasien';
    protected $fillable = ['id_registrasi', 'status'];

    public function registrasi()
    {
        return $this->belongsTo(Registrasi::class, 'id_registrasi', 'id_registrasi');
    }
}
