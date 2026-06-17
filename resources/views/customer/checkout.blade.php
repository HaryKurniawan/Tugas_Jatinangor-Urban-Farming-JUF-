@extends('layouts.app')

@section('title', 'Checkout - JUF')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
@endpush

@section('body')
<div class="checkout-page">
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="flex items-center gap-4">
                <a href="{{ route('customer.dashboard') }}" class="navbar-brand">🌿 JUF</a>
                <span class="badge badge-primary">{{ $user->customer_type }}</span>
            </div>
            <span>{{ $user->name }}</span>
        </div>
    </nav>

    @if(session('error'))
    <div class="container" style="margin-top: 1rem;">
        <div class="alert alert-danger">{{ session('error') }}</div>
    </div>
    @endif

    <div class="checkout-container">
        <div class="checkout-header">
            <h2>Checkout</h2>
        </div>

        <form action="{{ route('customer.checkout.place') }}" method="POST">
            @csrf
            <div class="checkout-grid">
                <!-- Shipping Details -->
                <div class="shipping-form">
                    <h3>Detail Pengiriman</h3>
                    <div class="form-group">
                        <label>Nama Penerima</label>
                        <input type="text" name="receiver_name" value="{{ $user->name }}" required>
                    </div>
                    <div class="form-group">
                        <label>Telepon Penerima</label>
                        <input type="text" name="receiver_phone" value="{{ $user->phone }}" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <textarea name="receiver_address" required>{{ $user->address }}</textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Kecamatan</label>
                            <input type="text" name="receiver_subdistrict" value="{{ $user->subdistrict }}" required>
                        </div>
                        <div class="form-group">
                            <label>Kota</label>
                            <input type="text" name="receiver_city" value="{{ $user->city }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Metode Pengiriman</label>
                        <select name="shipping_method" required>
                            <option value="Ambil Sendiri">Ambil Sendiri (Gratis)</option>
                            <option value="Diantar Operasional JUF">Diantar Operasional JUF (Rp{{ number_format($user->customer_type === 'Katering' ? 10000 : 5000) }})</option>
                            <option value="GoSend">GoSend (Bayar di Aplikasi)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Metode Pembayaran</label>
                        <select name="payment_method" required>
                            <option value="Tunai di Kebun">Tunai di Kebun</option>
                            <option value="COD">Bayar di Tempat (COD)</option>
                            <option value="ShopeePay">ShopeePay</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                        </select>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <h3>Ringkasan Pesanan</h3>
                    <div class="summary-items">
                        @php $subtotal = 0; @endphp
                        @foreach($cart as $item)
                        @php $itemTotal = $item['price'] * $item['qty']; $subtotal += $itemTotal; @endphp
                        <div class="summary-item">
                            <div class="summary-item-info">
                                <p class="summary-item-name">{{ $item['name'] }}</p>
                                <p class="summary-item-detail">{{ $item['qty'] }} {{ $item['unit'] }} × Rp{{ number_format($item['price']) }}</p>
                            </div>
                            <p class="summary-item-price">Rp{{ number_format($itemTotal) }}</p>
                        </div>
                        @endforeach
                    </div>
                    <div class="summary-totals">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>Rp{{ number_format($subtotal) }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Ongkos Kirim</span>
                            <span id="shippingFee">Rp0</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span id="totalPayment">Rp{{ number_format($subtotal) }}</span>
                        </div>
                    </div>
                    <button type="submit" class="checkout-btn">Buat Pesanan</button>
                </div>
            </div>
        </form>

        <a href="{{ route('customer.cart') }}" class="back-link">← Kembali ke Keranjang</a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const shippingSelect = document.querySelector('[name="shipping_method"]');
    const shippingFeeEl = document.getElementById('shippingFee');
    const totalPaymentEl = document.getElementById('totalPayment');
    const subtotal = {{ $subtotal }};

    shippingSelect.addEventListener('change', function() {
        const method = this.value;
        let fee = 0;
        if (method === 'Diantar Operasional JUF') {
            fee = '{{ $user->customer_type === "Katering" ? 10000 : 5000 }}';
        }
        shippingFeeEl.textContent = 'Rp' + parseInt(fee).toLocaleString('id-ID');
        totalPaymentEl.textContent = 'Rp' + (subtotal + parseInt(fee)).toLocaleString('id-ID');
    });
});
</script>
@endsection
