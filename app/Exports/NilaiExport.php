<?php

namespace App\Exports;

use App\Models\Nilai;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class NilaiExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Nilai::join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
            ->select(
                'siswa.nis',
                'siswa.nama',
                'nilai.tugas_harian',
                'nilai.ulangan_harian',
                'nilai.ujian_semester',
                'nilai.nilai_akhir',
                'nilai.ranking'
            )
            ->get();
    }

    public function headings(): array
    {
        return [
            'NIS',
            'Nama',
            'Tugas Harian',
            'Ulangan Harian',
            'Ujian Semester',
            'Nilai Akhir',
            'Ranking'
        ];
    }
}