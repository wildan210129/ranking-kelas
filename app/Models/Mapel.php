<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    protected $table = 'mapel';

    protected $fillable = [
        'nama_mapel'
    ];

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }
}