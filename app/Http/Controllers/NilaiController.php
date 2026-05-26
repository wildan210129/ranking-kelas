<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nilai;
use App\Models\Siswa;

class NilaiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $nilai = Nilai::join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
            ->select('nilai.*', 'siswa.nama')
            ->orderBy('ranking', 'asc')
            ->get();

        $siswa = Siswa::all();

        return view('nilai.index', compact('nilai', 'siswa'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'siswa_id' => 'required',
            'tugas_harian' => 'required|numeric|min:0|max:100',
            'ulangan_harian' => 'required|numeric|min:0|max:100',
            'ujian_semester' => 'required|numeric|min:0|max:100',

        ]);

        // HITUNG NILAI AKHIR

        $nilaiAkhir = (

            $request->tugas_harian +
            $request->ulangan_harian +
            $request->ujian_semester

        ) / 3;

        // SIMPAN

        Nilai::create([

            'siswa_id' => $request->siswa_id,

            'tugas_harian' => $request->tugas_harian,

            'ulangan_harian' => $request->ulangan_harian,

            'ujian_semester' => $request->ujian_semester,

            'nilai_akhir' => round($nilaiAkhir, 2),

            'ranking' => 0

        ]);

        // UPDATE RANKING OTOMATIS

        $dataRanking = Nilai::orderBy('nilai_akhir', 'desc')->get();

        foreach ($dataRanking as $index => $item) {

            $item->update([

                'ranking' => $index + 1

            ]);
        }

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Nilai berhasil ditambahkan');
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT EXCEL (CSV)
    |--------------------------------------------------------------------------
    */

    public function export()
    {
        $nilai = Nilai::join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
            ->select('nilai.*', 'siswa.nama', 'siswa.nis')
            ->orderBy('ranking', 'asc')
            ->get();

        $filename = 'data_nilai_siswa_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function() use ($nilai) {
            $file = fopen('php://output', 'w');

            // BOM for Excel UTF-8 compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header row
            fputcsv($file, [
                'Ranking',
                'NIS',
                'Nama Siswa',
                'Tugas Harian',
                'Ulangan Harian',
                'Ujian Semester',
                'Nilai Akhir',
            ]);

            // Data rows
            foreach ($nilai as $item) {
                fputcsv($file, [
                    $item->ranking,
                    $item->nis,
                    $item->nama,
                    $item->tugas_harian,
                    $item->ulangan_harian,
                    $item->ujian_semester,
                    $item->nilai_akhir,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        Nilai::findOrFail($id)->delete();

        // UPDATE RANKING LAGI

        $dataRanking = Nilai::orderBy('nilai_akhir', 'desc')->get();

        foreach ($dataRanking as $index => $item) {

            $item->update([

                'ranking' => $index + 1

            ]);
        }

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Data berhasil dihapus');
    }
}