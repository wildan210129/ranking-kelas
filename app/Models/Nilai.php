<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilai';

    protected $fillable = [

        'siswa_id',
        'tugas_harian',
        'ulangan_harian',
        'ujian_semester',
        'nilai_akhir',
        'ranking'

    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}