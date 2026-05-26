@extends('layouts.app')

@section('page-title', 'Data Kelas')
@section('page-subtitle', 'Manajemen daftar kelas dan jurusan siswa')

@section('content')

<!-- PAGE CARD -->
<div class="card-custom animate-fadeInUp">

    <div class="card-header-custom">
        <div>
            <h4 class="card-title">Daftar Kelas</h4>
            <p class="card-subtitle">Menampilkan seluruh data kelas yang aktif dalam sistem</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addKelasModal">
            <i class="fa-solid fa-plus me-2"></i> Tambah Kelas
        </button>
    </div>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table align-middle text-center mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px;">No</th>
                        <th>Nama Kelas</th>
                        <th>Jurusan</th>
                        <th style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelas as $item)
                    <tr>
                        <td>
                            <span class="fw-bold text-secondary">{{ $loop->iteration }}</span>
                        </td>
                        <td class="fw-bold text-primary">
                            {{ $item->nama_kelas }}
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border p-2" style="font-size: 13.5px; font-weight: 500; border-radius: 8px;">
                                <i class="fa-solid fa-graduation-cap text-primary me-2"></i>{{ $item->jurusan }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center align-items-center gap-2">
                                <button type="button" 
                                        class="btn btn-outline-primary btn-sm btn-edit-kelas" 
                                        data-id="{{ $item->id }}"
                                        data-nama="{{ $item->nama_kelas }}"
                                        data-jurusan="{{ $item->jurusan }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editKelasModal"
                                        title="Edit Kelas">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                
                                <form action="{{ route('kelas.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas {{ $item->nama_kelas }}? Semua siswa dan nilai yang terikat dengan kelas ini juga akan terpengaruh.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus Kelas">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <i class="fa-solid fa-school-flag"></i>
                                <h5>Belum Ada Data Kelas</h5>
                                <p>Silakan klik tombol "Tambah Kelas" untuk menginput data kelas baru.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH KELAS -->
<div class="modal fade" id="addKelasModal" tabindex="-1" aria-labelledby="addKelasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-lg); background: var(--bg-card);">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="addKelasModalLabel" style="font-size: 20px; letter-spacing: -0.3px;">
                    <i class="fa-solid fa-circle-plus text-primary me-2"></i> Tambah Kelas Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('kelas.store') }}" method="POST">
                @csrf
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label" for="nama_kelas">Nama Kelas</label>
                        <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" placeholder="Contoh: X IPA 1, XII IPS 2" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label" for="jurusan">Jurusan</label>
                        <input type="text" class="form-control" id="jurusan" name="jurusan" placeholder="Contoh: MIPA, IPS, Bahasa" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Kelas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT KELAS -->
<div class="modal fade" id="editKelasModal" tabindex="-1" aria-labelledby="editKelasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-lg); background: var(--bg-card);">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="editKelasModalLabel" style="font-size: 20px; letter-spacing: -0.3px;">
                    <i class="fa-solid fa-pen-to-square text-primary me-2"></i> Edit Kelas
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editKelasForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label" for="edit_nama_kelas">Nama Kelas</label>
                        <input type="text" class="form-control" id="edit_nama_kelas" name="nama_kelas" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label" for="edit_jurusan">Jurusan</label>
                        <input type="text" class="form-control" id="edit_jurusan" name="jurusan" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-arrows-rotate me-1"></i> Update Kelas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.btn-edit-kelas');
        editButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const jurusan = this.getAttribute('data-jurusan');
                
                const form = document.getElementById('editKelasForm');
                form.setAttribute('action', `/kelas/${id}`);
                
                document.getElementById('edit_nama_kelas').value = nama;
                document.getElementById('edit_jurusan').value = jurusan;
            });
        });
    });
</script>

@endsection