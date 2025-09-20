@extends('layouts.app')

@section('title', 'Pesanan Aktif - LaundryKita')

@section('content')
<div class="d-flex">
    <!-- Sidebar Kasir -->
    <div class="sidebar bg-white border-end" style="width: 250px; min-height: 100vh;">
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
                <a href="{{ url('/kasir/pesanan-baru') }}" class="nav-link text-dark px-3 py-2">
                    <i class="bi bi-plus-lg me-2"></i> Pesanan Baru
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ url('/kasir/pesanan-aktif') }}" 
                   class="nav-link active fw-bold text-white rounded px-3 py-2 bg-accent">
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
        <h2 class="fw-bold">Pesanan Aktif</h2>
        <p class="text-muted mb-4">Daftar pesanan yang sedang dikerjakan</p>

        <!-- Daftar Pesanan -->
        <div class="card shadow-sm border-0 rounded-3 p-3">
            <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">
                <div>
                    <h6 class="fw-bold mb-1">ORD001 - John Doe</h6>
                    <small class="text-muted">Wash & Fold • 5.5 kg</small>
                    <p class="fw-bold mb-0">Rp27.500</p>
                </div>
                <div class="text-end">
                    <button class="btn btn-orange btn-sm btn-update">Update ke Siap Diambil</button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">
                <div>
                    <h6 class="fw-bold mb-1">ORD002 - Alice Johnson</h6>
                    <small class="text-muted">Dry Cleaning • 2 kg</small>
                    <p class="fw-bold mb-0">Rp25.000</p>
                </div>
                <div class="text-end">
                    <button class="btn btn-orange btn-sm btn-update">Update ke Selesai</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .text-accent {
        color: #FF9800 !important;
    }
    .bg-accent {
        background-color: #FF9800 !important;
    }
    .btn-orange {
        background: #FF9800;
        color: #fff;
        border-radius: 25px;
        padding: 6px 18px;
        font-weight: 500;
        border: none;
    }
    .btn-orange:hover {
        background: #e68900;
        color: #fff;
    }
</style>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const buttons = document.querySelectorAll(".btn-update");

        buttons.forEach(btn => {
            btn.addEventListener("click", function() {
                Swal.fire({
                    icon: 'success',
                    title: '✅ Status pesanan berhasil diperbarui',
                    showConfirmButton: false,
                    timer: 1800
                });
            });
        });
    });
</script>
@endsection
