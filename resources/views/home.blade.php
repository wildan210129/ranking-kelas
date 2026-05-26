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

<!-- CARD STATISTIK -->

<div class="row g-4">

    <div class="col-md-4">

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

    <div class="col-md-4">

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

    <div class="col-md-4">

        <div class="stat-card">

            <div class="stat-icon bg-orange">

                <i class="fa-solid fa-trophy"></i>

            </div>

            <h3>

                @if($rankingSatu)

                    {{ $rankingSatu->siswa?->nama ?? '-' }}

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

<!-- TABLE -->

<div class="card-custom mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="fw-bold">
                Top Ranking
            </h4>

            <p class="text-muted mb-0">
                Data siswa dengan ranking tertinggi
            </p>

        </div>

    </div>

    <div class="table-responsive">

        <table class="table align-middle text-center">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama</th>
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

                    <td class="fw-semibold">
                        {{ $item->siswa?->nama ?? '-' }}
                    </td>

                    <td>
                        {{ $item->siswa?->nis ?? '-' }}
                    </td>

                    <td>

                        <span class="badge bg-success p-2">

                            {{ $item->nilai_akhir }}

                        </span>

                    </td>

                    <td>

                        <span class="badge bg-warning text-dark p-2">

                            #{{ $item->ranking }}

                        </span>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5">
                        Belum ada data
                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection