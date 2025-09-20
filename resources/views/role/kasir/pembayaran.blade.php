@extends('layouts.app')

@section('title', 'Pembayaran - LaundryKita')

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
                <a href="{{ url('/kasir/pesanan-aktif') }}" class="nav-link text-dark px-3 py-2">
                    <i class="bi bi-file-text me-2"></i> Pesanan Aktif
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ url('/kasir/pembayaran') }}" 
                   class="nav-link active fw-bold text-white rounded px-3 py-2 bg-accent">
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
        <h2 class="fw-bold">Pembayaran</h2>
        <p class="text-muted mb-4">Pilih pesanan untuk diproses pembayarannya</p>

        <div class="row">
            <!-- Order List -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 rounded-3 p-4">
                    <h5 class="fw-bold mb-3">Daftar Pesanan</h5>
                    <input type="text" id="searchBox" placeholder="Cari berdasarkan nama..." 
                           class="form-control mb-3">

                    <div class="order-item border rounded p-3 mb-2 cursor-pointer hover-bg"
                         data-customer="alice johnson"
                         onclick="showReceipt('ORD002', 'Alice Johnson', 'Dry Cleaning - 2kg', 25000)">
                        <p class="fw-bold mb-1">ORD002 - Alice Johnson</p>
                        <small class="text-muted">Dry Cleaning - 2kg</small>
                        <p class="fw-bold mb-0">Rp25.000</p>
                    </div>

                    <div class="order-item border rounded p-3 mb-2 cursor-pointer hover-bg"
                         data-customer="bob wilson"
                         onclick="showReceipt('ORD003', 'Bob Wilson', 'Wash & Fold - 5kg', 30500)">
                        <p class="fw-bold mb-1">ORD003 - Bob Wilson</p>
                        <small class="text-muted">Wash & Fold - 5kg</small>
                        <p class="fw-bold mb-0">Rp30.500</p>
                    </div>
                </div>
            </div>

            <!-- Receipt Preview -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 rounded-3 p-4">
                    <h5 class="fw-bold mb-3">Struk Pembayaran</h5>
                    <div id="receipt-box" class="text-muted">
                        Pilih pesanan dari daftar untuk memproses pembayaran
                    </div>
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
    .hover-bg:hover {
        background-color: #f8f9fa;
    }
</style>

<script>
    // Filter search berdasarkan nama
    document.getElementById("searchBox").addEventListener("input", function() {
        const query = this.value.toLowerCase();
        const orders = document.querySelectorAll(".order-item");

        orders.forEach(order => {
            const customer = order.dataset.customer;
            order.style.display = customer.includes(query) ? "block" : "none";
        });
    });

    // Tampilkan struk
    function showReceipt(orderId, customer, service, amount) {
        document.getElementById('receipt-box').innerHTML = `
            <div id="receipt-content">
                <h6 class="fw-bold mb-3 text-accent">LaundryKita</h6>
                <hr>
                <p><b>Order ID:</b> ${orderId}</p>
                <p><b>Customer:</b> ${customer}</p>
                <p><b>Service:</b> ${service}</p>
                <p><b>Total:</b> Rp${amount.toLocaleString('id-ID')}</p>
                <hr>
                <p class="mt-2 text-muted small">Terima kasih telah menggunakan LaundryKita!</p>
            </div>
            <button onclick="printReceipt()" class="mt-3 btn btn-orange btn-sm">Cetak Struk</button>
        `;
    }

    // Cetak struk dengan desain rapi
    function printReceipt() {
        let receiptContent = document.getElementById('receipt-content').innerHTML;
        let newWindow = window.open('', '', 'width=400,height=600');
        newWindow.document.write(`
            <html>
            <head>
                <title>Print Receipt</title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 20px; }
                    h2 { color: #FF9800; text-align: center; margin-bottom: 10px; }
                    hr { border: 0; border-top: 1px dashed #ccc; margin: 10px 0; }
                    p { margin: 4px 0; font-size: 14px; }
                    .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
                </style>
            </head>
            <body>
                <h2>LaundryKita</h2>
                ${receiptContent}
                <div class="footer">LaundryKita - Struk Resmi</div>
            </body>
            </html>
        `);
        newWindow.document.close();
        newWindow.print();
    }
</script>
@endsection
