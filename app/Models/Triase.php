<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Triase extends Model
{
    protected $table = 'triases';
    protected $primaryKey = 'id_triase';
    protected $fillable = ['id_registrasi', 'prioritas', 'keluhan', 'tekanan_darah', 'suhu'];

    public function registrasi()
    {
        return $this->belongsTo(Registrasi::class, 'id_registrasi', 'id_registrasi');
    }
}
