@extends('layouts.app')

@section('title', 'LaundryKita - Digital Laundry Management')

@section('content')
<!-- Header/Navbar -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="{{ url('/') }}">
            LAUNDRYKITA
        </a>
        <div class="ms-auto">
            <a href="{{ route('login') }}" class="btn btn-outline-secondary me-2">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-warning">Daftar</a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="py-5 text-center">
    <div class="container">
        <h1 class="fw-bold display-5 mb-3">
            DIGITAL LAUNDRY <br> MANAGEMENT
        </h1>
        <p class="lead text-muted mb-4">
            Nikmati kemudahan laundry digital. Atur layanan, lacak pesanan, dan ambil cucian tanpa repot.
        </p>
        <p class="text-secondary mb-4" style="max-width: 700px; margin: auto;">
            Sebagai platform laundry digital, kami menghadirkan layanan modern yang mengutamakan 
            kecepatan, kualitas, dan kenyamanan. Mulai dari drop-off hingga cucian siap diambil, 
            semua dapat dipantau secara real-time melalui sistem kami. Laundry jadi lebih teratur, 
            efisien, dan bebas khawatir.
        </p>
        <a href="{{ route('register') }}" class="btn btn-orange btn-lg mt-3">
            Get started today 
        </a>
    </div>
</section>
<!-- Footer -->
<footer class="py-4 bg-light mt-5">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="text-muted">© @KelompokA.Basdat 2025</span>
        <div>
            <a href="#" class="text-muted me-3"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-muted me-3"><i class="bi bi-tiktok"></i></a>
            <a href="#" class="text-muted"><i class="bi bi-geo-alt-fill"></i></a>
        </div>
    </div>
</footer>
@endsection
