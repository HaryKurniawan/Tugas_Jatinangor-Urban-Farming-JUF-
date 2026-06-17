@extends('layouts.app')

@section('title', 'Dashboard Pelanggan - JUF')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/customer.css') }}">
@endpush

@section('body')
<div class="dashboard">
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="flex items-center gap-4">
                <a href="{{ route('customer.dashboard') }}" class="navbar-brand">🌿 JUF</a>
                <span class="badge badge-primary">{{ $user->customer_type }}</span>
            </div>
            <div class="navbar-nav">
                <div class="notification-bell" x-data="{ open: false }">
                    <button @click="open = !open" class="nav-link">
                        🔔
                        @if($unreadCount > 0)
                        <span class="notification-count">{{ $unreadCount }}</span>
                        @endif
                    </button>
                    <div x-show="open" @click.outside="open = false" class="notification-dropdown">
                        <div class="notification-header">
                            <h4>Notifikasi</h4>
                            @if($unreadCount > 0)
                            <form action="{{ route('customer.notifications.read') }}" method="POST">
                                @csrf
                                <button class="btn btn-sm" style="color: var(--primary);">Tandai semua dibaca</button>
                            </form>
                            @endif
                        </div>
                        @forelse($notifications as $notif)
                        <div class="notification-item {{ $notif->is_read ? '' : 'unread' }}">
                            <h4>{{ $notif->title }}</h4>
                            <p>{{ $notif->message }}</p>
                            <p class="time">{{ $notif->created_at->diffForHumans() }}</p>
                        </div>
                        @empty
                        <p style="padding: 1rem; text-align: center; color: var(--gray-700);">Tidak ada notifikasi</p>
                        @endforelse
                    </div>
                </div>
                <span>{{ $user->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-secondary btn-sm">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    @if(session('success'))
    <div class="container" style="margin-top: 1rem;">
        <div class="alert alert-success">{{ session('success') }}</div>
    </div>
    @endif

    <!-- Main Content -->
    <div class="container" style="padding: 2rem 1.5rem;">
        <div class="tab-nav" x-data="{ activeTab: 'catalog' }">
            <button @click="activeTab = 'catalog'" :class="activeTab === 'catalog' ? 'tab-btn active' : 'tab-btn'">Katalog</button>
            <button @click="activeTab = 'cart'" :class="activeTab === 'cart' ? 'tab-btn active' : 'tab-btn'">Keranjang</button>
            <button @click="activeTab = 'orders'" :class="activeTab === 'orders' ? 'tab-btn active' : 'tab-btn'">Pesanan Saya</button>
            <button @click="activeTab = 'profile'" :class="activeTab === 'profile' ? 'tab-btn active' : 'tab-btn'">Profil</button>
        </div>

        <div class="tab-content">
            <!-- Katalog Tab -->
            <div x-show="activeTab === 'catalog'">
                <h2 style="margin-bottom: 1.5rem;">Katalog Produk</h2>
                <div class="catalog-grid">
                    @foreach($products as $product)
                    <div class="catalog-card">
                        <h3>{{ $product->name }}</h3>
                        <p class="product-type">{{ $product->type }}</p>
                        <p class="price">Rp{{ number_format($user->customer_type === 'Katering' ? $product->price_per_kg : $product->price_per_pack) }}/{{ $user->customer_type === 'Katering' ? 'kg' : 'pack' }}</p>
                        <p class="stock {{ $product->stock < 10 ? 'stock-danger' : 'stock-good' }}">Stok: {{ $product->stock }}</p>
                        
                        <form action="{{ route('customer.cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="qty-input">
                                <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}">
                                <button type="submit" class="btn btn-primary btn-sm">+ Keranjang</button>
                            </div>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Cart Tab -->
            <div x-show="activeTab === 'cart'">
                <h2 style="margin-bottom: 1.5rem;">Keranjang Belanja</h2>
                @if(count($cart) > 0)
                <div class="cart-items">
                    @foreach($cart as $item)
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <h4>{{ $item['name'] }}</h4>
                            <p>{{ $item['type'] }} - Rp{{ number_format($item['price']) }}/{{ $item['unit'] }}</p>
                        </div>
                        <div class="cart-item-actions">
                            <form action="{{ route('customer.cart.update') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                                <input type="number" name="qty" value="{{ $item['qty'] }}" min="0" style="width: 70px; padding: 0.5rem; border: 1px solid var(--gray-400); border-radius: var(--radius); text-align: center;">
                                <button class="btn btn-sm" style="color: var(--info);">Update</button>
                            </form>
                            <form action="{{ route('customer.cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                                <button class="btn btn-sm" style="color: var(--danger);">Hapus</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="cart-total">
                    <span class="total-label">Total</span>
                    <span class="total-value">Rp{{ number_format(collect($cart)->sum(fn($item) => $item['price'] * $item['qty'])) }}</span>
                </div>
                <div style="text-align: right; margin-top: 1rem;">
                    <a href="{{ route('customer.checkout') }}" class="btn btn-primary">Checkout →</a>
                </div>
                @else
                <div class="cart-empty">
                    <p>Keranjang kosong</p>
                </div>
                @endif
            </div>

            <!-- Orders Tab -->
            <div x-show="activeTab === 'orders'">
                <h2 style="margin-bottom: 1.5rem;">Pesanan Saya</h2>
                @if($orders->count() > 0)
                <div class="order-list">
                    @foreach($orders as $order)
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <p class="order-invoice">{{ $order->invoice_number }}</p>
                                <p class="order-date">{{ $order->created_at->format('d M Y H:i') }}</p>
                                <p class="order-total">Total: Rp{{ number_format($order->total_payment) }}</p>
                            </div>
                            <div style="text-align: right;">
                                <span class="order-status {{ $order->status === 'Selesai' ? 'status-completed' : ($order->status === 'Dibatalkan' ? 'status-cancelled' : 'status-pending') }}">
                                    {{ $order->status }}
                                </span>
                                <p style="font-size: 0.875rem; color: var(--gray-700); margin-top: 0.5rem;">{{ $order->items->count() }} item</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p style="text-align: center; color: var(--gray-700); padding: 3rem;">Belum ada pesanan</p>
                @endif
            </div>

            <!-- Profile Tab -->
            <div x-show="activeTab === 'profile'">
                <h2 style="margin-bottom: 1.5rem;">Profil Saya</h2>
                <form action="{{ route('customer.profile.update') }}" method="POST" class="profile-form">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="name" value="{{ $user->name }}">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="{{ $user->email }}" disabled style="background: var(--gray-200);">
                    </div>
                    <div class="form-group">
                        <label>Telepon</label>
                        <input type="text" name="phone" value="{{ $user->phone }}">
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="address">{{ $user->address }}</textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Kecamatan</label>
                            <input type="text" name="subdistrict" value="{{ $user->subdistrict }}">
                        </div>
                        <div class="form-group">
                            <label>Kota</label>
                            <input type="text" name="city" value="{{ $user->city }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
