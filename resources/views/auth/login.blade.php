@extends('layouts.app')

@section('title', 'Login - LaundryKita')

@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height: 100vh; background: #f9f9f9;">
    <div class="auth-card text-center">

        <!-- Logo -->
        <h4 class="brand-logo mb-4">LAUNDRYKITA</h4>

        <h5 class="fw-bold">Selamat datang</h5>
        <p class="text-muted mb-4">Masuk ke akun LaundryKita Kamu</p>

        <!-- Pesan error -->
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3 text-start">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" placeholder=" Masukan email" required>
            </div>

            <div class="mb-3 text-start">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" placeholder="Masukan password" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-dark">Masuk</button>
            </div>
        </form>

        <p class="mt-3">
            Apakah kamu tidak punya akun?
            <a href="{{ route('register') }}" class="text-decoration-none">Daftar</a>
        </p>

        <!-- Tombol Kembali (di bawah, tanpa kotak) -->
        <p class="mt-4">
            <a href="{{ url('/') }}" class="text-muted text-decoration-none">&larr; Kembali</a>
        </p>
    </div>
</div>
@endsection
