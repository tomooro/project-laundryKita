@extends('layouts.app')

@section('title', 'Kelola Layanan - LaundryKita')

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
                <a href="{{ url('/pemilik/karyawan') }}" class="nav-link text-dark px-3 py-2">
                    <i class="bi bi-people me-2"></i> Karyawan
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ url('/pemilik/layanan') }}" class="nav-link active fw-bold text-white rounded px-3 py-2" style="background: #FF9800;">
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
                <h2 class="fw-bold text-dark">Manajemen Layanan</h2>
                <p class="text-muted mb-0">Kelola layanan laundry, harga, dan waktu pengerjaan</p>
            </div>
            <button class="btn btn-orange" data-bs-toggle="modal" data-bs-target="#tambahLayananModal">
                + Tambah Layanan
            </button>
        </div>

        <!-- Statistik -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-3 p-3">
                    <h6 class="text-muted">Total Layanan</h6>
                    <h3 class="fw-bold text-accent">3</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-3 p-3">
                    <h6 class="text-muted">Harga Rata-rata</h6>
                    <h3 class="fw-bold text-dark">Rp 12.000/kg</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-3 p-3">
                    <h6 class="text-muted">Rata-rata Waktu Pengerjaan</h6>
                    <h3 class="fw-bold text-dark">18 jam</h3>
                </div>
            </div>
        </div>

        <!-- Daftar Layanan -->
        <h5 class="fw-bold mb-3">Daftar Layanan</h5>

        <div class="card shadow-sm border-0 rounded-3 p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0">Cuci & Lipat</h6>
                    <small class="text-muted">ID: LYN001 • Rp 10.000/kg • 24 jam</small>
                </div>
                <div>
                    <button class="btn btn-sm btn-primary btn-edit" data-name="Cuci & Lipat" data-price="10000" data-time="24">Edit</button>
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3 p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0">Dry Cleaning</h6>
                    <small class="text-muted">ID: LYN002 • Rp 15.000/kg • 48 jam</small>
                </div>
                <div>
                    <button class="btn btn-sm btn-primary btn-edit" data-name="Dry Cleaning" data-price="15000" data-time="48">Edit</button>
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3 p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0">Setrika</h6>
                    <small class="text-muted">ID: LYN003 • Rp 12.000/kg • 12 jam</small>
                </div>
                <div>
                    <button class="btn btn-sm btn-primary btn-edit" data-name="Setrika" data-price="12000" data-time="12">Edit</button>
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahLayananModal" tabindex="-1" aria-labelledby="tambahLayananLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content rounded-3 border-0 shadow">
      <div class="modal-header bg-accent text-white">
        <h5 class="modal-title">Tambah Layanan Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formTambahLayanan">
          <div class="mb-3">
            <label class="form-label">Nama Layanan</label>
            <input type="text" class="form-control" placeholder="Masukkan nama layanan">
          </div>
          <div class="mb-3">
            <label class="form-label">Harga per Kg</label>
            <input type="number" class="form-control" placeholder="Contoh: 12000">
          </div>
          <div class="mb-3">
            <label class="form-label">Waktu Pengerjaan (jam)</label>
            <input type="number" class="form-control" placeholder="Contoh: 24">
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
        <button class="btn btn-orange" id="btnTambahLayanan">Tambahkan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editLayananModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content rounded-3 border-0 shadow">
      <div class="modal-header bg-accent text-white">
        <h5 class="modal-title">Edit Layanan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formEditLayanan">
          <div class="mb-3">
            <label class="form-label">Nama Layanan</label>
            <input type="text" id="editNama" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Harga per Kg</label>
            <input type="number" id="editHarga" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Waktu Pengerjaan (jam)</label>
            <input type="number" id="editWaktu" class="form-control">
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
    // Tambah
    document.getElementById('btnTambahLayanan').addEventListener('click', function () {
        var modal = bootstrap.Modal.getInstance(document.getElementById('tambahLayananModal'));
        modal.hide();
        Swal.fire({ icon: 'success', title: 'Layanan Ditambahkan!', text: '🎉 Layanan baru berhasil ditambahkan.', confirmButtonColor: '#FF9800' });
    });

    // Edit
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editNama').value = this.dataset.name;
            document.getElementById('editHarga').value = this.dataset.price;
            document.getElementById('editWaktu').value = this.dataset.time;
            new bootstrap.Modal(document.getElementById('editLayananModal')).show();
        });
    });

    document.getElementById('btnSimpanEdit').addEventListener('click', function () {
        var modal = bootstrap.Modal.getInstance(document.getElementById('editLayananModal'));
        modal.hide();
        Swal.fire({ icon: 'success', title: 'Perubahan Disimpan!', text: '✅ Data layanan berhasil diperbarui.', confirmButtonColor: '#FF9800' });
    });

    // Hapus
    document.querySelectorAll('.btn-danger').forEach(btn => {
        btn.addEventListener('click', function () {
            Swal.fire({
                title: 'Yakin hapus layanan ini?',
                text: "Layanan akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ icon: 'success', title: 'Terhapus!', text: 'Layanan berhasil dihapus.', confirmButtonColor: '#FF9800' });
                }
            });
        });
    });
</script>
@endpush

<style>
    .text-accent { color: #ff9800 !important; }
    .bg-accent { background-color: #ff9800 !important; }
    .btn-orange {
        background: #FF9800;
        color: #fff;
        border-radius: 25px;
        padding: 8px 20px;
        font-weight: 500;
        border: none;
    }
    .btn-orange:hover { background: #e68900; color: #fff; }
</style>
@endsection
