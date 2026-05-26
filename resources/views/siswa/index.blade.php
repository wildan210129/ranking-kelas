@extends('layouts.app')

@section('page-title', 'Data Siswa')
@section('page-subtitle', 'Manajemen daftar dan biodata lengkap siswa')

@section('content')

<!-- PAGE CARD -->
<div class="card-custom animate-fadeInUp">

    <div class="card-header-custom">
        <div>
            <h4 class="card-title">Daftar Siswa</h4>
            <p class="card-subtitle">Menampilkan biodata, NIS, dan kelas seluruh siswa aktif</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSiswaModal">
            <i class="fa-solid fa-plus me-2"></i> Tambah Siswa
        </button>
    </div>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table align-middle text-center mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px;">No</th>
                        <th>NIS</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas / Jurusan</th>
                        <th>Alamat</th>
                        <th style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa as $item)
                    <tr>
                        <td>
                            <span class="fw-bold text-secondary">{{ $loop->iteration }}</span>
                        </td>
                        <td class="text-secondary fw-semibold">
                            {{ $item->nis }}
                        </td>
                        <td class="fw-bold text-primary">
                            {{ $item->nama }}
                        </td>
                        <td>
                            @if($item->kelas)
                                <span class="badge bg-light text-dark border p-2" style="font-size: 13px; font-weight: 600; border-radius: 8px;">
                                    <i class="fa-solid fa-school text-primary me-2"></i>{{ $item->kelas->nama_kelas }} 
                                    <span class="text-muted font-normal">({{ $item->kelas->jurusan }})</span>
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger p-2" style="font-size: 13px;">
                                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Kelas Terhapus
                                </span>
                            @endif
                        </td>
                        <td class="text-muted" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $item->alamat }}
                        </td>
                        <td>
                            <div class="d-flex justify-content-center align-items-center gap-2">
                                <button type="button" 
                                        class="btn btn-outline-primary btn-sm btn-edit-siswa" 
                                        data-id="{{ $item->id }}"
                                        data-kelas-id="{{ $item->kelas_id }}"
                                        data-nis="{{ $item->nis }}"
                                        data-nama="{{ $item->nama }}"
                                        data-alamat="{{ $item->alamat }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editSiswaModal"
                                        title="Edit Siswa">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                
                                <form action="{{ route('siswa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus siswa {{ $item->nama }}? Data nilai dan ranking siswa ini juga akan dihapus permanen.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus Siswa">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-solid fa-user-slash"></i>
                                <h5>Belum Ada Data Siswa</h5>
                                <p>Silakan klik tombol "Tambah Siswa" untuk menginput data siswa baru.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH SISWA -->
<div class="modal fade" id="addSiswaModal" tabindex="-1" aria-labelledby="addSiswaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-lg); background: var(--bg-card);">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="addSiswaModalLabel" style="font-size: 20px; letter-spacing: -0.3px;">
                    <i class="fa-solid fa-user-plus text-primary me-2"></i> Tambah Siswa Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('siswa.store') }}" method="POST">
                @csrf
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label" for="kelas_id">Pilih Kelas</label>
                        <select name="kelas_id" id="kelas_id" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }} ({{ $k->jurusan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="nis">NIS (Nomor Induk Siswa)</label>
                        <input type="text" class="form-control" id="nis" name="nis" placeholder="Contoh: 12049, 12050" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="nama">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap siswa" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label" for="alamat">Alamat Tinggal</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap siswa" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT SISWA -->
<div class="modal fade" id="editSiswaModal" tabindex="-1" aria-labelledby="editSiswaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-lg); background: var(--bg-card);">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="editSiswaModalLabel" style="font-size: 20px; letter-spacing: -0.3px;">
                    <i class="fa-solid fa-user-pen text-primary me-2"></i> Edit Data Siswa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editSiswaForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label" for="edit_kelas_id">Pilih Kelas</label>
                        <select name="kelas_id" id="edit_kelas_id" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }} ({{ $k->jurusan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="edit_nis">NIS (Nomor Induk Siswa)</label>
                        <input type="text" class="form-control" id="edit_nis" name="nis" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="edit_nama">Nama Lengkap</label>
                        <input type="text" class="form-control" id="edit_nama" name="nama" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label" for="edit_alamat">Alamat Tinggal</label>
                        <textarea class="form-control" id="edit_alamat" name="alamat" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-arrows-rotate me-1"></i> Update Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.btn-edit-siswa');
        editButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const kelasId = this.getAttribute('data-kelas-id');
                const nis = this.getAttribute('data-nis');
                const nama = this.getAttribute('data-nama');
                const alamat = this.getAttribute('data-alamat');
                
                const form = document.getElementById('editSiswaForm');
                form.setAttribute('action', `/siswa/${id}`);
                
                document.getElementById('edit_kelas_id').value = kelasId;
                document.getElementById('edit_nis').value = nis;
                document.getElementById('edit_nama').value = nama;
                document.getElementById('edit_alamat').value = alamat;
            });
        });
    });
</script>

@endsection