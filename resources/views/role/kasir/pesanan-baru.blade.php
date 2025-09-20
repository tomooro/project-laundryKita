@extends('layouts.app')

@section('title', 'Pesanan Baru - LaundryKita')

@section('content')
<div class="d-flex">
    <!-- Sidebar Kasir -->
    <div class="sidebar bg-white border-end d-flex flex-column" style="width: 250px; min-height: 100vh;">
        <div class="p-4">
            <h4 class="fw-bold text-accent">LaundryKita</h4>
            <p class="text-muted">Portal Kasir</p>
        </div>
        <ul class="nav flex-column px-3">
            <li class="nav-item mb-2">
                <a href="{{ url('/kasir') }}" class="nav-link text-dark px-3 py-2">
                    <i class="bi bi-grid me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ url('/kasir/pesanan-baru') }}" 
                   class="nav-link active fw-bold text-white rounded px-3 py-2 bg-accent">
                    <i class="bi bi-plus-lg me-2"></i> Pesanan Baru
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ url('/kasir/pesanan-aktif') }}" class="nav-link text-dark px-3 py-2">
                    <i class="bi bi-file-text me-2"></i> Pesanan Aktif
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ url('/kasir/pembayaran') }}" class="nav-link text-dark px-3 py-2">
                    <i class="bi bi-credit-card me-2"></i> Pembayaran
                </a>
            </li>
        </ul>
        <div class="mt-auto px-3 pb-4">
            <a href="{{ url('/login') }}" class="btn btn-outline-danger w-100">
                <i class="bi bi-box-arrow-right me-2"></i> Keluar
            </a>
        </div>
    </div>

    <!-- Konten -->
    <div class="flex-grow-1 p-4" style="background: #f8f9fa;">
        <h2 class="fw-bold">Pesanan Baru</h2>
        <p class="text-muted mb-4">Masukkan detail pesanan pelanggan</p>

        <div class="row g-4">
            <!-- Form Pesanan -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-3 p-4">
                    <h5 class="fw-bold mb-4">Formulir Pesanan</h5>
                    <form onsubmit="event.preventDefault(); showSuccessModal(); updateDetail();">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <input type="text" id="nama" placeholder="Nama Pelanggan" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" id="telepon" placeholder="Nomor Telepon" class="form-control" required>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <input type="email" id="email" placeholder="Alamat Email" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <input type="number" id="berat" placeholder="Berat (kg)" class="form-control" min="1" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <select id="layanan" class="form-select" required>
                                <option value="">Pilih jenis layanan</option>
                                <option value="Cuci Lipat">Cuci Lipat</option>
                                <option value="Cuci Kering">Cuci Kering</option>
                                <option value="Express Wash">Express Wash</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <textarea id="catatan" placeholder="Catatan tambahan" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-orange">Buat Pesanan</button>
                    </form>
                </div>
            </div>

            <!-- Detail Pesanan -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-3 p-4">
                    <h5 class="fw-bold mb-3">Detail Pesanan</h5>
                    <ul class="list-unstyled" id="detailPesanan">
                        <li><i class="bi bi-person me-2"></i>Nama: <span class="fw-bold">-</span></li>
                        <li><i class="bi bi-telephone me-2"></i>Telepon: <span class="fw-bold">-</span></li>
                        <li><i class="bi bi-envelope me-2"></i>Email: <span class="fw-bold">-</span></li>
                        <li><i class="bi bi-basket me-2"></i>Layanan: <span class="fw-bold">-</span></li>
                        <li><i class="bi bi-box me-2"></i>Berat: <span class="fw-bold">-</span></li>
                        <li><i class="bi bi-cash-coin me-2"></i>Estimasi Harga: <span class="fw-bold">Rp0</span></li>
                        <li><i class="bi bi-sticky me-2"></i>Catatan: <span class="fw-bold">-</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-3 shadow">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold text-success">
            <i class="bi bi-check-circle-fill me-2"></i> Pesanan Berhasil
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p>Pesanan sudah berhasil dibuat dan masuk ke sistem.</p>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-orange" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
    const hargaPerKg = 10000; // contoh harga Rp10.000 per kg

    function updateDetail() {
        const nama = document.getElementById('nama').value || "-";
        const telepon = document.getElementById('telepon').value || "-";
        const email = document.getElementById('email').value || "-";
        const layanan = document.getElementById('layanan').value || "-";
        const berat = document.getElementById('berat').value || "0";
        const catatan = document.getElementById('catatan').value || "-";

        const total = berat > 0 ? berat * hargaPerKg : 0;

        document.getElementById('detailPesanan').innerHTML = `
            <li><i class="bi bi-person me-2"></i>Nama: <span class="fw-bold">${nama}</span></li>
            <li><i class="bi bi-telephone me-2"></i>Telepon: <span class="fw-bold">${telepon}</span></li>
            <li><i class="bi bi-envelope me-2"></i>Email: <span class="fw-bold">${email}</span></li>
            <li><i class="bi bi-basket me-2"></i>Layanan: <span class="fw-bold">${layanan}</span></li>
            <li><i class="bi bi-box me-2"></i>Berat: <span class="fw-bold">${berat} kg</span></li>
            <li><i class="bi bi-cash-coin me-2"></i>Estimasi Harga: <span class="fw-bold">Rp${total.toLocaleString('id-ID')}</span></li>
            <li><i class="bi bi-sticky me-2"></i>Catatan: <span class="fw-bold">${catatan}</span></li>
        `;
    }

    // realtime update saat user input
    document.querySelectorAll("#nama,#telepon,#email,#layanan,#berat,#catatan").forEach(el => {
        el.addEventListener("input", updateDetail);
    });

    function showSuccessModal() {
        var modal = new bootstrap.Modal(document.getElementById('successModal'));
        modal.show();
    }
</script>

<style>
    .text-accent { color: #FF9800 !important; }
    .bg-accent { background-color: #FF9800 !important; }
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
