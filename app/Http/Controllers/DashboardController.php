<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Nilai;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKelas = Kelas::count();
        $totalSiswa = Siswa::count();
        $rataNilai = round(Nilai::avg('nilai_akhir') ?? 0, 2);

        $ranking1 = DB::table('nilai')
            ->join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
            ->orderByDesc('nilai_akhir')
            ->select('siswa.nama', 'nilai.nilai_akhir')
            ->first();

        $topSiswa = DB::table('nilai')
            ->join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
            ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->orderByDesc('nilai_akhir')
            ->select(
                'siswa.nama',
                'siswa.nis',
                'kelas.nama_kelas',
                'nilai.nilai_akhir'
            )
            ->limit(10)
            ->get();

        return view('home', compact(
            'totalKelas',
            'totalSiswa',
            'rataNilai',
            'ranking1',
            'topSiswa'
        ));
    }
}