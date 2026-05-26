<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ranking extends Model
{
    protected $table = 'ranking';

    protected $fillable = [
        'siswa_id',
        'total_nilai',
        'peringkat'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}