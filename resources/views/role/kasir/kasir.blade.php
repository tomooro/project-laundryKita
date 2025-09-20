@extends('layouts.app')

@section('title', 'Dashboard Kasir - LaundryKita')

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
                <a href="{{ url('/kasir') }}" 
                   class="nav-link active fw-bold text-white rounded px-3 py-2 bg-accent">
                    <i class="bi bi-grid me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ url('/kasir/pesanan-baru') }}" class="nav-link text-dark px-3 py-2">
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
        <h2 class="fw-bold">Dashboard Kasir</h2>
        <p class="text-muted mb-4">Ringkasan aktivitas operasional hari ini</p>

        <!-- Statistik -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3 p-3 text-center">
                    <h6 class="text-muted">Pesanan Hari Ini</h6>
                    <h3 class="fw-bold text-accent">0</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3 p-3 text-center">
                    <h6 class="text-muted">Pesanan Aktif</h6>
                    <h3 class="fw-bold text-accent">3</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3 p-3 text-center">
                    <h6 class="text-muted">Siap Diambil</h6>
                    <h3 class="fw-bold text-accent">1</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3 p-3 text-center">
                    <h6 class="text-muted">Pendapatan Hari Ini</h6>
                    <h3 class="fw-bold text-accent">Rp0</h3>
                </div>
            </div>
        </div>

        <!-- Pesanan Terbaru -->
        <div class="card shadow-sm border-0 rounded-3 p-3">
            <h5 class="fw-bold mb-3">Pesanan Terbaru</h5>
            @forelse($orders as $order)
                <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">
                    <div>
                        <h6 class="fw-bold mb-0">{{ $order['id'] }} - {{ $order['customer'] }}</h6>
                        <small class="text-muted">Total: Rp{{ number_format($order['total'],0,',','.') }}</small>
                    </div>
                    <div class="text-end">
                        <span class="badge 
                            @if($order['status'] == 'Diproses') bg-warning text-dark 
                            @elseif($order['status'] == 'Selesai') bg-success 
                            @else bg-secondary @endif">
                            {{ $order['status'] }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-muted">Belum ada pesanan terbaru.</p>
            @endforelse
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
</style>
@endsection
