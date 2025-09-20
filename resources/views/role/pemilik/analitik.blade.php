@extends('layouts.app')

@section('title', 'Analitik Bisnis - LaundryKita')

@section('content')
<div class="d-flex">
    <!-- Sidebar Konsisten -->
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
                <a href="{{ url('/pemilik/layanan') }}" class="nav-link text-dark px-3 py-2">
                    <i class="bi bi-gear me-2"></i> Layanan
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ url('/pemilik/analitik') }}" class="nav-link active fw-bold text-white rounded px-3 py-2" style="background: #FF9800;">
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
        <h2 class="fw-bold text-dark mb-4">Analitik Bisnis</h2>

        <!-- Filter Periode -->
        <div class="mb-4">
            <label for="periode" class="form-label fw-bold">Pilih Periode:</label>
            <select id="periode" class="form-select w-auto d-inline-block" onchange="updateChart()">
                <option value="7">7 Hari</option>
                <option value="30" selected>30 Hari</option>
                <option value="90">90 Hari</option>
            </select>
        </div>

        <!-- Grafik -->
        <div class="row">
            <div class="col-lg-7 mb-4">
                <div class="card shadow-sm border-0 rounded-3 p-3">
                    <h5 class="card-title">Pendapatan</h5>
                    <canvas id="revenueChart" style="height: 250px;"></canvas>
                </div>
            </div>
            <div class="col-lg-5 mb-4">
                <div class="card shadow-sm border-0 rounded-3 p-3">
                    <h5 class="card-title">Popularitas Layanan</h5>
                    <canvas id="serviceChart" style="height: 200px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>

        <!-- Performa Layanan -->
        <div class="card shadow-sm border-0 rounded-3 p-3">
            <h5 class="card-title">Performa Layanan</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Layanan</th>
                            <th>Jumlah Pesanan</th>
                            <th>Pendapatan (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Wash & Fold</td>
                            <td>120</td>
                            <td>Rp 6.000.000</td>
                        </tr>
                        <tr>
                            <td>Dry Cleaning</td>
                            <td>80</td>
                            <td>Rp 4.000.000</td>
                        </tr>
                        <tr>
                            <td>Express Wash</td>
                            <td>50</td>
                            <td>Rp 3.000.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let revenueChart, serviceChart;

    function renderRevenueChart(labels, data) {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        if (revenueChart) revenueChart.destroy();

        revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: data,
                    borderColor: '#FF9800',
                    backgroundColor: 'rgba(255,152,0,0.2)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    function renderServiceChart() {
        const ctx = document.getElementById('serviceChart').getContext('2d');
        if (serviceChart) serviceChart.destroy();

        serviceChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Wash & Fold', 'Dry Cleaning', 'Express Wash'],
                datasets: [{
                    data: [50, 25, 25],
                    backgroundColor: ['#FF9800', '#FFB74D', '#FFE0B2']
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    function updateChart() {
        const periode = document.getElementById('periode').value;
        let labels = [], data = [];

        if (periode == 7) {
            labels = ['H1','H2','H3','H4','H5','H6','H7'];
            data = [20000, 25000, 30000, 28000, 32000, 35000, 40000];
        } else if (periode == 30) {
            labels = Array.from({length: 30}, (_, i) => 'H' + (i+1));
            data = Array.from({length: 30}, () => Math.floor(Math.random() * 50000) + 20000);
        } else {
            labels = Array.from({length: 90}, (_, i) => 'H' + (i+1));
            data = Array.from({length: 90}, () => Math.floor(Math.random() * 50000) + 20000);
        }

        renderRevenueChart(labels, data);
    }

    // Render awal
    updateChart();
    renderServiceChart();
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
