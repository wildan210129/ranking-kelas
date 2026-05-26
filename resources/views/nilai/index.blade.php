@extends('layouts.app')

@section('page-title', 'Input Nilai Siswa')
@section('page-subtitle', 'Kalkulasi nilai akhir dan ranking secara dinamis')

@section('content')

<!-- HEADER & STATS -->
<div class="row g-4 mb-4">
    <!-- Stat card for total students graded -->
    <div class="col-md-6 col-lg-4">
        <div class="stat-card animate-fadeInUp">
            <div class="stat-icon bg-blue">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <h3>
                {{ count($nilai) }}
            </h3>
            <p>
                Siswa Dinilai
            </p>
        </div>
    </div>

    <!-- Stat card for average class grade -->
    <div class="col-md-6 col-lg-4">
        <div class="stat-card animate-fadeInUp delay-1">
            <div class="stat-icon bg-green">
                <i class="fa-solid fa-chart-simple"></i>
            </div>
            <h3>
                @if(count($nilai) > 0)
                    {{ round($nilai->avg('nilai_akhir'), 2) }}
                @else
                    -
                @endif
            </h3>
            <p>
                Rata-rata Nilai Akhir
            </p>
        </div>
    </div>

    <!-- Stat card for highest rank student -->
    <div class="col-md-6 col-lg-4">
        <div class="stat-card animate-fadeInUp delay-2">
            <div class="stat-icon bg-orange">
                <i class="fa-solid fa-award"></i>
            </div>
            <h3>
                @if(count($nilai) > 0 && $nilai->where('ranking', 1)->first())
                    {{ $nilai->where('ranking', 1)->first()->nama }}
                @else
                    -
                @endif
            </h3>
            <p>
                Peringkat Terbaik (Ranking 1)
            </p>
        </div>
    </div>
</div>

<!-- FORM INPUT -->
<div class="card-custom mb-4 animate-fadeInUp delay-3">
    <div class="card-header-custom mb-3">
        <div>
            <h4 class="card-title"><i class="fa-solid fa-circle-plus text-primary me-2"></i> Input Nilai Baru</h4>
            <p class="card-subtitle">Silakan pilih siswa dan masukkan skor tugas, ulangan, serta ujian</p>
        </div>
    </div>

    <form action="{{ route('nilai.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <!-- PILIH SISWA -->
            <div class="col-md-12 col-lg-3">
                <label class="form-label" for="siswa_id">Pilih Siswa</label>
                <select name="siswa_id" id="siswa_id" class="form-select" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswa as $item)
                        <!-- If student is not graded yet, show them -->
                        @if(!$nilai->contains('siswa_id', $item->id))
                            <option value="{{ $item->id }}">
                                {{ $item->nama }} (NIS: {{ $item->nis }})
                            </option>
                        @endif
                    @endforeach
                </select>
                <small class="text-muted d-block mt-1">Hanya menampilkan siswa yang belum dinilai.</small>
            </div>

            <!-- TUGAS HARIAN -->
            <div class="col-md-4 col-lg-3">
                <label class="form-label" for="tugas_harian">Tugas Harian (30%)</label>
                <input type="number" 
                       id="tugas_harian" 
                       name="tugas_harian" 
                       class="form-control" 
                       placeholder="Skor 0 - 100" 
                       min="0" 
                       max="100" 
                       required>
            </div>

            <!-- ULANGAN HARIAN -->
            <div class="col-md-4 col-lg-3">
                <label class="form-label" for="ulangan_harian">Ulangan Harian (30%)</label>
                <input type="number" 
                       id="ulangan_harian" 
                       name="ulangan_harian" 
                       class="form-control" 
                       placeholder="Skor 0 - 100" 
                       min="0" 
                       max="100" 
                       required>
            </div>

            <!-- UJIAN SEMESTER -->
            <div class="col-md-4 col-lg-3">
                <label class="form-label" for="ujian_semester">Ujian Semester (40%)</label>
                <input type="number" 
                       id="ujian_semester" 
                       name="ujian_semester" 
                       class="form-control" 
                       placeholder="Skor 0 - 100" 
                       min="0" 
                       max="100" 
                       required>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-square-poll-horizontal me-2"></i> Hitung & Simpan Nilai
            </button>
        </div>
    </form>
</div>

<!-- TABLE DATA -->
<div class="card-custom animate-fadeInUp delay-4">
    <div class="card-header-custom">
        <div>
            <h4 class="card-title">Peringkat & Nilai Akhir Siswa</h4>
            <p class="card-subtitle">Urutan ranking berdasarkan rata-rata terbobot nilai akhir siswa</p>
        </div>
        <a href="{{ route('nilai.export') }}" class="btn btn-export">
            <i class="fa-solid fa-file-excel me-2"></i> Export Ke Excel
        </a>
    </div>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table align-middle text-center mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px;">No</th>
                        <th>Nama Siswa</th>
                        <th>Tugas</th>
                        <th>Ulangan</th>
                        <th>Ujian</th>
                        <th>Nilai Akhir</th>
                        <th>Ranking</th>
                        <th style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nilai as $item)
                    <tr>
                        <td>
                            <span class="fw-bold text-secondary">{{ $loop->iteration }}</span>
                        </td>
                        <td class="fw-bold text-primary">
                            {{ $item->nama }}
                        </td>
                        <td>{{ $item->tugas_harian }}</td>
                        <td>{{ $item->ulangan_harian }}</td>
                        <td>{{ $item->ujian_semester }}</td>
                        <td>
                            <span class="badge badge-nilai">
                                {{ number_format($item->nilai_akhir, 2) }}
                            </span>
                        </td>
                        <td>
                            @if($item->ranking == 1)
                                <span class="badge badge-rank-1">
                                    🥇 Peringkat 1
                                </span>
                            @elseif($item->ranking == 2)
                                <span class="badge badge-rank-2">
                                    🥈 Peringkat 2
                                </span>
                            @elseif($item->ranking == 3)
                                <span class="badge badge-rank-3">
                                    🥉 Peringkat 3
                                </span>
                            @else
                                <span class="badge badge-rank-default">
                                    #{{ $item->ranking }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('nilai.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data nilai {{ $item->nama }}? Ranking seluruh siswa akan dihitung ulang secara otomatis.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus Nilai">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fa-solid fa-chart-column"></i>
                                <h5>Belum Ada Data Nilai</h5>
                                <p>Silakan input nilai siswa di atas untuk melihat peringkat otomatis.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection