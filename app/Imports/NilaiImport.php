<?php

namespace App\Imports;

use App\Models\Nilai;
use App\Exports\NilaiExport;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Facades\Excel;

class NilaiImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        unset($rows[0]);

        foreach ($rows as $row) {

            $nilaiAkhir = (
                $row[2] +
                $row[3] +
                $row[4]
            ) / 3;

            Nilai::create([
                'siswa_id' => $row[1],
                'tugas_harian' => $row[2],
                'ulangan_harian' => $row[3],
                'ujian_semester' => $row[4],
                'nilai_akhir' => round($nilaiAkhir, 2),
                'ranking' => 0,
            ]);
        }

        $data = Nilai::orderByDesc('nilai_akhir')->get();

        foreach ($data as $index => $item) {
            $item->update([
                'ranking' => $index + 1
            ]);
        }
    }
}