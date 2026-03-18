<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disposisi extends Model
{
    protected $table = 'disposisis';
    protected $primaryKey = 'id_disposisi';
    protected $fillable = ['id_registrasi', 'jenis_disposisi'];

    public function registrasi()
    {
        return $this->belongsTo(Registrasi::class, 'id_registrasi', 'id_registrasi');
    }
}
