@extends('layouts.app')

@section('title', 'JUF - Jatinangor Urban Farming')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('body')
<div class="home-page">
    <!-- Header -->
    <nav class="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand">🌿 JUF</a>
            <div class="navbar-nav">
                @if(Auth::check())
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary">Masuk</a>
                    <a href="{{ route('register') }}" class="btn" style="border: 2px solid white; color: white;">Daftar</a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <h1>Sayuran Segar Langsung dari Kebun</h1>
            <p>Selada, Pakcoy, Kangkung, Bayam — Organik, Segar, Berkualitas</p>
            <p class="hero-subtitle">Tersedia untuk: Reguler | Katering | Mitra</p>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section">
        <div class="container">
            <div class="section-title">
                <h2>Produk Kami</h2>
                <p>Pilihan sayuran segar berkualitas untuk kebutuhan Anda</p>
            </div>
            
            <div class="grid grid-cols-4">
                @foreach($products as $product)
                <div class="product-card">
                    <div class="product-icon">🥬</div>
                    <h3>{{ $product->name }}</h3>
                    <p class="product-type">{{ $product->type }}</p>
                    
                    <div class="product-prices">
                        <div class="price-row">
                            <span class="price-label">Harga Reguler:</span>
                            <span class="price-value">Rp{{ number_format($product->price_per_pack) }}/pack</span>
                        </div>
                        <div class="price-row">
                            <span class="price-label">Harga Katering:</span>
                            <span class="price-value">Rp{{ number_format($product->price_per_kg) }}/kg</span>
                        </div>
                    </div>
                    
                    <div class="stock-info {{ $product->stock < 10 ? 'stock-low' : 'stock-high' }}">
                        Stok: {{ $product->stock }} kemasan
                    </div>
                    
                    @if($product->stock < 10)
                        <p class="low-stock-warning">⚠️ Stok hampir habis</p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            <div class="section-title">
                <h2>Cara Pemesanan</h2>
            </div>
            
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-icon">📱</div>
                    <h4>1. Daftar & Login</h4>
                    <p>Buat akun dengan tipe pelanggan yang sesuai</p>
                </div>
                <div class="step-card">
                    <div class="step-icon">🛒</div>
                    <h4>2. Pilih & Pesan</h4>
                    <p>Pilih sayuran dan tentukan pengiriman</p>
                </div>
                <div class="step-card">
                    <div class="step-icon">🚚</div>
                    <h4>3. Terima Pesanan</h4>
                    <p>Pesanan sampai ke lokasi Anda</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 JUF - Jatinangor Urban Farming</p>
        </div>
    </footer>
</div>
@endsection
