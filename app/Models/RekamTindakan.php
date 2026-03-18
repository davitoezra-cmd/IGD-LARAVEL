<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekamTindakan extends Model
{
    protected $table = 'rekam_tindakans';
    protected $primaryKey = 'id_rekam_tindakan';
    protected $fillable = ['id_tindakan', 'id_registrasi'];
    public function tindakan()
    {
        return $this->belongsTo(Tindakan::class, 'id_tindakan', 'id_tindakan'); 
    }
}
