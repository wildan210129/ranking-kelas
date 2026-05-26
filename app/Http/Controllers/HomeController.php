<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Nilai;

class HomeController extends Controller
{
    public function index()
    {
        $totalKelas = Kelas::count();

        $totalSiswa = Siswa::count();

        $rataNilai = round(
            Nilai::avg('nilai_akhir'),
            1
        );

        $rankingSatu = Nilai::with('siswa')
                            ->orderBy('ranking', 'asc')
                            ->first();

        $topRanking = Nilai::with('siswa')
                            ->orderBy('ranking', 'asc')
                            ->take(5)
                            ->get();

        return view('home', compact(
            'totalKelas',
            'totalSiswa',
            'rataNilai',
            'rankingSatu',
            'topRanking'
        ));
    }
}