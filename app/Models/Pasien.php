<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $table = 'pasiens';
    protected $primaryKey = 'id_pasien';
    protected $fillable = ['nama', 'nik', 'alamat', 'telepon'];

    public function registrasis()
    {
        return $this->hasMany(Registrasi::class, 'id_pasien', 'id_pasien');
    }
}
