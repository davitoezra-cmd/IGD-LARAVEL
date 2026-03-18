<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $table = 'pasiens';
    protected $primaryKey = 'id_pasien';
    protected $fillable = ['nama_pasien', 'tanggal_lahir', 'jenis_kelamin', 'alamat'];

    public function registrasis()
    {
        return $this->hasMany(Registrasi::class, 'id_pasien', 'id_pasien');
    }
}
