@extends('layouts.app')

@section('title', 'Kelola Karyawan - LaundryKita')

@section('content')
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar bg-white border-end" style="width: 250px; min-height: 100vh;">
        <div class="p-4">
            <h4 class="fw-bold text-accent">LaundryKita</h4>
            <p class="text-muted">Portal Pemilik</p>
        </div>
        <ul class="nav flex-column px-3">
            <li class="nav-item mb-2">
                <a href="{{ url('/pemilik') }}" class="nav-link text-dark px-3 py-2">
                    <i class="bi bi-grid me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ url('/pemilik/karyawan') }}" class="nav-link active fw-bold text-white rounded px-3 py-2" style="background: #FF9800;">
                    <i class="bi bi-people me-2"></i> Karyawan
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ url('/pemilik/layanan') }}" class="nav-link text-dark px-3 py-2">
                    <i class="bi bi-gear me-2"></i> Layanan
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ url('/pemilik/analitik') }}" class="nav-link text-dark px-3 py-2">
                    <i class="bi bi-bar-chart-line me-2"></i> Analitik
                </a>
            </li>
        </ul>
        <div class="mt-auto px-3 pb-4">
            <a href="{{ url('/login') }}" class="btn btn-outline-danger w-100">Keluar</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4" style="background: #f8f9fa;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark">Manajemen Karyawan</h2>
                <p class="text-muted mb-0">Atur dan kelola kasir di LaundryKita</p>
            </div>
            <button class="btn btn-orange" data-bs-toggle="modal" data-bs-target="#tambahKaryawanModal">
                + Tambah Kasir
            </button>
        </div>

        <!-- Statistik -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-3 p-3">
                    <h6 class="text-muted">Total Kasir</h6>
                    <h3 class="fw-bold text-accent">2</h3>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-3 p-3">
                    <h6 class="text-muted">Status</h6>
                    <h3 class="fw-bold text-success">Semua Aktif</h3>
                </div>
            </div>
        </div>

        <!-- Daftar Karyawan -->
        <h5 class="fw-bold mb-3">Daftar Kasir</h5>

        <div class="card shadow-sm border-0 rounded-3 p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0">Jane Smith</h6>
                    <small class="text-muted">Kasir • jane@laundrykita.com</small>
                </div>
                <div>
                    <button class="btn btn-sm btn-primary btn-edit" data-name="Jane Smith" data-email="jane@laundrykita.com">Edit</button>
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3 p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0">Budi Santoso</h6>
                    <small class="text-muted">Kasir • budi@laundrykita.com</small>
                </div>
                <div>
                    <button class="btn btn-sm btn-primary btn-edit" data-name="Budi Santoso" data-email="budi@laundrykita.com">Edit</button>
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Karyawan -->
<div class="modal fade" id="tambahKaryawanModal" tabindex="-1" aria-labelledby="tambahKaryawanLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content rounded-3 border-0 shadow">
      <div class="modal-header bg-accent text-white">
        <h5 class="modal-title" id="tambahKaryawanLabel">Tambah Kasir Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formTambahKaryawan">
          <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" placeholder="Masukkan nama lengkap">
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" placeholder="Masukkan email">
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
        <button class="btn btn-orange" id="btnTambahKaryawan">Tambahkan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Karyawan -->
<div class="modal fade" id="editKaryawanModal" tabindex="-1" aria-labelledby="editKaryawanLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content rounded-3 border-0 shadow">
      <div class="modal-header bg-accent text-white">
        <h5 class="modal-title" id="editKaryawanLabel">Edit Data Kasir</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formEditKaryawan">
          <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" id="editNama" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" id="editEmail" class="form-control">
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
        <button class="btn btn-orange" id="btnSimpanEdit">Simpan Perubahan</button>
      </div>
    </div>
  </div>
</div>

<!-- Script SweetAlert -->
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Tambah Karyawan
    document.getElementById('btnTambahKaryawan').addEventListener('click', function () {
        var modal = bootstrap.Modal.getInstance(document.getElementById('tambahKaryawanModal'));
        modal.hide();

        Swal.fire({
            icon: 'success',
            title: 'Kasir Ditambahkan!',
            text: '🎉 Kasir baru berhasil ditambahkan ke daftar.',
            confirmButtonColor: '#FF9800'
        });
    });

    // Edit Karyawan
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            let name = this.getAttribute('data-name');
            let email = this.getAttribute('data-email');

            document.getElementById('editNama').value = name;
            document.getElementById('editEmail').value = email;

            let modal = new bootstrap.Modal(document.getElementById('editKaryawanModal'));
            modal.show();
        });
    });

    document.getElementById('btnSimpanEdit').addEventListener('click', function () {
        var modal = bootstrap.Modal.getInstance(document.getElementById('editKaryawanModal'));
        modal.hide();

        Swal.fire({
            icon: 'success',
            title: 'Perubahan Disimpan!',
            text: '✅ Data kasir berhasil diperbarui.',
            confirmButtonColor: '#FF9800'
        });
    });

    // Konfirmasi Hapus
    document.querySelectorAll('.btn-danger').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Kasir ini akan dihapus secara permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Terhapus!',
                        text: 'Kasir berhasil dihapus.',
                        confirmButtonColor: '#FF9800'
                    });
                }
            });
        });
    });
</script>
@endpush

<style>
    .text-accent {
        color: #ff9800 !important; /* oranye */
    }
    .bg-accent {
        background-color: #ff9800 !important;
    }
    .btn-orange {
        background: #FF9800;
        color: #fff;
        border-radius: 25px;
        padding: 8px 20px;
        font-weight: 500;
        border: none;
    }
    .btn-orange:hover {
        background: #e68900;
        color: #fff;
    }
</style>
@endsection
