@extends('layouts.app')

@section('content')

<!-- HEADER -->

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>

        <h2 class="fw-bold mb-1">
            Dashboard Admin
        </h2>

        <p class="text-muted mb-0">
            Selamat datang di Sistem Ranking Kelas
        </p>

    </div>

    <div>

        <span class="badge bg-primary p-3 fs-6">

            <i class="fa-solid fa-calendar-days me-2"></i>

            {{ date('d M Y') }}

        </span>

    </div>

</div>

<!-- STATISTIK -->

<div class="row g-4 mb-4">

    <!-- TOTAL KELAS -->

    <div class="col-md-3">

        <div class="stat-card">

            <div class="stat-icon bg-blue">

                <i class="fa-solid fa-school"></i>

            </div>

            <h3>
                {{ $totalKelas }}
            </h3>

            <p>
                Total Kelas
            </p>

        </div>

    </div>

    <!-- TOTAL SISWA -->

    <div class="col-md-3">

        <div class="stat-card">

            <div class="stat-icon bg-green">

                <i class="fa-solid fa-users"></i>

            </div>

            <h3>
                {{ $totalSiswa }}
            </h3>

            <p>
                Total Siswa
            </p>

        </div>

    </div>

    <!-- RATA RATA -->

    <div class="col-md-3">

        <div class="stat-card">

            <div class="stat-icon bg-orange">

                <i class="fa-solid fa-chart-line"></i>

            </div>

            <h3>
                {{ $rataNilai }}
            </h3>

            <p>
                Rata-rata Nilai
            </p>

        </div>

    </div>

    <!-- RANKING 1 -->

    <div class="col-md-3">

        <div class="stat-card">

            <div class="stat-icon bg-purple">

                <i class="fa-solid fa-trophy"></i>

            </div>

            <h3>

                @if($rankingSatu)

                    {{ $rankingSatu->siswa->nama }}

                @else

                    -

                @endif

            </h3>

            <p>
                Ranking 1
            </p>

        </div>

    </div>

</div>

<!-- TABLE TOP RANKING -->

<div class="card-custom">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>

            <h4 class="fw-bold mb-1">
                Top Ranking Siswa
            </h4>

            <p class="text-muted mb-0">
                Daftar siswa dengan nilai tertinggi
            </p>

        </div>

        <div>

            <span class="badge bg-success p-2">

                <i class="fa-solid fa-award me-1"></i>

                Ranking Terbaik

            </span>

        </div>

    </div>

    <!-- TABLE -->

    <div class="table-responsive">

        <table class="table align-middle text-center">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Nilai Akhir</th>
                    <th>Ranking</th>

                </tr>

            </thead>

            <tbody>

                @forelse($topRanking as $item)

                <tr>

                    <td>

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        <div class="d-flex align-items-center justify-content-center gap-2">

                            <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center"
                                 style="width:40px;height:40px;">

                                {{ strtoupper(substr($item->siswa->nama,0,1)) }}

                            </div>

                            <span class="fw-semibold">

                                {{ $item->siswa->nama }}

                            </span>

                        </div>

                    </td>

                    <td>

                        {{ $item->siswa->nis }}

                    </td>

                    <td>

                        <span class="badge bg-success p-2">

                            {{ $item->nilai_akhir }}

                        </span>

                    </td>

                    <td>

                        @if($item->ranking == 1)

                            <span class="badge bg-warning text-dark p-2">
                                🥇 #1
                            </span>

                        @elseif($item->ranking == 2)

                            <span class="badge bg-secondary p-2">
                                🥈 #2
                            </span>

                        @elseif($item->ranking == 3)

                            <span class="badge p-2"
                                  style="background:#cd7f32;">
                                🥉 #3
                            </span>

                        @else

                            <span class="badge bg-dark p-2">
                                #{{ $item->ranking }}
                            </span>

                        @endif

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="py-5">

                        <div class="text-center">

                            <i class="fa-solid fa-chart-column fs-1 text-secondary mb-3"></i>

                            <h5 class="text-muted">
                                Belum ada data ranking
                            </h5>

                        </div>

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection