@extends('layouts.app')

@section('title', 'Dashboard Pemilik - LaundryKita')

@section('content')
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar bg-white border-end" style="width: 250px; min-height: 100vh;">
        <div class="p-4 border-bottom">
            <h4 class="fw-bold text-orange">LaundryKita</h4>
            <p class="text-muted">Portal Pemilik</p>
        </div>
        <ul class="nav flex-column px-3 mt-3">
            <li class="nav-item mb-2">
                <a href="{{ url('/pemilik') }}" class="nav-link active fw-bold text-white rounded px-3 py-2 bg-orange">
                    <i class="bi bi-grid me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ url('/pemilik/karyawan') }}" class="nav-link text-dark px-3 py-2">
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

    <!-- Konten Utama -->
    <div class="flex-grow-1 p-4" style="background: #f8f9fa;">
        <h2 class="fw-bold mb-4 text-brand">Ringkasan Bisnis</h2>
        <p class="text-muted">Selamat datang kembali, Pemilik! Berikut performa bisnis laundry kamu.</p>

        <!-- Kartu Statistik -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body">
                        <h6 class="text-muted">Pendapatan Hari Ini</h6>
                        <h4 class="fw-bold text-orange">Rp0</h4>
                        <small class="text-success">+12% dari kemarin</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body">
                        <h6 class="text-muted">Pesanan Hari Ini</h6>
                        <h4 class="fw-bold text-brand">0</h4>
                        <small class="text-success">+8% dari kemarin</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body">
                        <h6 class="text-muted">Pesanan Aktif</h6>
                        <h4 class="fw-bold text-orange">3</h4>
                        <small class="text-muted">Sedang diproses</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body">
                        <h6 class="text-muted">Karyawan Aktif</h6>
                        <h4 class="fw-bold text-brand">3</h4>
                        <small class="text-muted">Sedang bekerja</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ringkasan & Layanan -->
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-3 mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3 text-orange">Ringkasan Pendapatan</h6>
                        <p class="text-muted">Detail pendapatan berdasarkan periode waktu</p>
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="fw-bold text-brand">Rp0</h5>
                                <small>Hari Ini</small>
                            </div>
                            <div>
                                <h5 class="fw-bold text-orange">Rp0</h5>
                                <small>Minggu Ini</small>
                            </div>
                            <div>
                                <h5 class="fw-bold text-brand">Rp0</h5>
                                <small>Bulan Ini</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-3 mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3 text-orange">Layanan Terpopuler</h6>
                        <p class="mb-1">1. Cuci Lipat <span class="text-brand">2 pesanan</span></p>
                        <p class="mb-1">2. Dry Cleaning <span class="text-orange">1 pesanan</span></p>
                        <p class="mb-1">3. Setrika <span class="text-brand">0 pesanan</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .text-brand { color: #0a3d62; }   /* Biru Tua */
    .text-orange { color: #FF9800; } /* Oranye Brand */
    .bg-orange { background-color: #FF9800 !important; }
</style>
@endpush
