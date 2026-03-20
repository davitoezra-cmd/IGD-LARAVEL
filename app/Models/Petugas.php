<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    protected $table = 'petugas';
    protected $primaryKey = 'id_petugas';
    protected $fillable = ['nama_petugas', 'jabatan','telepon'];

    public function registrasis()
    {
        return $this->hasMany(Registrasi::class, 'id_petugas', 'id_petugas');
    }
}
