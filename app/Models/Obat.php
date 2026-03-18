<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obats';
    protected $primaryKey = 'id_obat';
    protected $fillable = ['nama_obat'];

    public function rekamObats()
    {
        return $this->hasMany(RekamObat::class, 'id_obat', 'id_obat');
    }
}
