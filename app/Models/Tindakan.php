<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tindakan extends Model
{
    protected $table = 'tindakans';
    protected $primaryKey = 'id_tindakan';
    protected $fillable = ['nama_tindakan','biaya'];

    public function rekamTindakans()
    {
        return $this->hasMany(RekamTindakan::class, 'id_tindakan', 'id_tindakan');
    }
}
