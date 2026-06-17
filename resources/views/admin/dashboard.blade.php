@extends('layouts.app')

@section('title', 'Panel Admin - JUF')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('body')
<div class="admin-layout">
    <!-- Admin Navbar -->
    <nav class="admin-nav">
        <div class="container">
            <div class="admin-brand">
                <span>🌿 JUF Admin</span>
                <span class="admin-badge">Admin</span>
            </div>
            <div class="navbar-nav">
                <span>{{ $user->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-secondary btn-sm" style="background: white; color: #e74c3c;">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    @if(session('success'))
    <div class="container" style="margin-top: 1rem;">
        <div class="alert alert-success">{{ session('success') }}</div>
    </div>
    @endif

    @if(session('error'))
    <div class="container" style="margin-top: 1rem;">
        <div class="alert alert-danger">{{ session('error') }}</div>
    </div>
    @endif

    <div class="container" style="padding: 2rem 1.5rem;">
        <div class="admin-tabs" x-data="{ activeTab: 'orders' }">
            <button @click="activeTab = 'orders'" :class="activeTab === 'orders' ? 'admin-tab active' : 'admin-tab'">Pesanan</button>
            <button @click="activeTab = 'qc'" :class="activeTab === 'qc' ? 'admin-tab active' : 'admin-tab'">QC</button>
            <button @click="activeTab = 'stock'" :class="activeTab === 'stock' ? 'admin-tab active' : 'admin-tab'">Stok</button>
            <button @click="activeTab = 'dist_mitra'" :class="activeTab === 'dist_mitra' ? 'admin-tab active' : 'admin-tab'">Distribusi Mitra</button>
            <button @click="activeTab = 'financial'" :class="activeTab === 'financial' ? 'admin-tab active' : 'admin-tab'">Keuangan</button>
        </div>

        <div class="admin-content">
            <!-- Orders Tab -->
            <div x-show="activeTab === 'orders'">
                <h2 style="margin-bottom: 1.5rem;">Pesanan Masuk</h2>
                @if($orders->count() > 0)
                <div class="order-list">
                    @foreach($orders as $order)
                    <div class="admin-order-card">
                        <div class="order-card-header">
                            <div class="order-card-info">
                                <h4>{{ $order->invoice_number }}</h4>
                                <p>{{ $order->customer_name }} ({{ $order->customer_type }})</p>
                            </div>
                            <div class="order-card-total">Rp{{ number_format($order->total_payment) }}</div>
                        </div>
                        <span class="order-status {{ $order->status === 'Selesai' ? 'status-completed' : ($order->status === 'Dibatalkan' ? 'status-cancelled' : 'status-pending') }}">
                            {{ $order->status }}
                        </span>
                        <div class="order-card-actions">
                            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                                @csrf
                                <select name="status" onchange="this.form.submit()">
                                    <option value="">Ubah Status</option>
                                    <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
                                    <option value="Sedang Diproses">Sedang Diproses</option>
                                    <option value="Sedang Dikemas">Sedang Dikemas</option>
                                    <option value="Siap Dikirim">Siap Dikirim</option>
                                    <option value="Sedang Dikirim">Sedang Dikirim</option>
                                    <option value="Selesai">Selesai</option>
                                </select>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p style="text-align: center; color: var(--gray-700); padding: 3rem;">Tidak ada pesanan</p>
                @endif
            </div>

            <!-- QC Tab -->
            <div x-show="activeTab === 'qc'">
                <h2 style="margin-bottom: 1.5rem;">Quality Control</h2>
                <form action="{{ route('admin.qc.store') }}" method="POST" class="qc-form">
                    @csrf
                    <div class="qc-form-grid">
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Sayuran</label>
                            <select name="vegetable" required>
                                <option value="Selada">Selada</option>
                                <option value="Pakcoy">Pakcoy</option>
                                <option value="Kangkung">Kangkung</option>
                                <option value="Bayam">Bayam</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Berat Panen (kg)</label>
                            <input type="number" name="harvest_weight_kg" step="0.1" required>
                        </div>
                        <div class="form-group">
                            <label>Kemasan Hasil</label>
                            <input type="number" name="resulting_packs" required>
                        </div>
                        <div class="form-group">
                            <label>Petugas</label>
                            <input type="text" name="officer_name" required>
                        </div>
                        <div class="form-group" style="grid-column: span 2;">
                            <label>Catatan</label>
                            <input type="text" name="notes">
                        </div>
                    </div>
                    <div class="qc-checklist">
                        <label><input type="checkbox" name="checklist[]" value="Tekstur"> Tekstur</label>
                        <label><input type="checkbox" name="checklist[]" value="Warna Daun"> Warna Daun</label>
                        <label><input type="checkbox" name="checklist[]" value="Ketebalan Daun"> Ketebalan Daun</label>
                        <label><input type="checkbox" name="checklist[]" value="Akar"> Akar</label>
                        <label><input type="checkbox" name="checklist[]" value="Kelembaban"> Kelembaban</label>
                    </div>
                    <button type="submit" class="btn btn-danger" style="margin-top: 1rem;">Simpan QC</button>
                </form>
            </div>

            <!-- Stock Tab -->
            <div x-show="activeTab === 'stock'">
                <h2 style="margin-bottom: 1.5rem;">Manajemen Stok</h2>
                <div class="stock-grid">
                    @foreach($products as $product)
                    <div class="stock-card">
                        <h4>{{ $product->name }} ({{ $product->type }})</h4>
                        <p class="stock-value {{ $product->stock < 10 ? 'danger' : 'good' }}">{{ $product->stock }} kemasan</p>
                    </div>
                    @endforeach
                </div>
                <form action="{{ route('admin.stock.update') }}" method="POST" class="stock-form">
                    @csrf
                    <div class="stock-form-grid">
                        <div class="form-group">
                            <label>Produk</label>
                            <select name="product_id" required>
                                @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jumlah</label>
                            <input type="number" name="qty" required>
                        </div>
                        <div class="form-group">
                            <label>Tipe</label>
                            <select name="type" required>
                                <option value="in">Masuk</option>
                                <option value="out">Keluar</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <input type="text" name="description" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-danger">Update Stok</button>
                </form>
            </div>

            <!-- Distribution Tab -->
            <div x-show="activeTab === 'dist_mitra'">
                <h2 style="margin-bottom: 1.5rem;">Distribusi Harian ke Mitra</h2>
                @if($mitraDists->count() > 0)
                <div style="margin-bottom: 1.5rem;">
                    @foreach($mitraDists as $md)
                    <div class="distribution-card">
                        <div class="distribution-header">
                            <h4>{{ $md->mitra_name }}</h4>
                            <span class="badge badge-info">{{ $md->date->format('d M Y') }}</span>
                        </div>
                        <p class="distribution-items">
                            @foreach($md->items as $item)
                            {{ $item->vegetable }}: {{ $item->distributed_qty }} kemasan, {{ $item->sold_qty }} terjual, {{ $item->return_qty }} retur{{ $loop->last ? '' : ', ' }}
                            @endforeach
                        </p>
                    </div>
                    @endforeach
                </div>
                @endif
                <form action="{{ route('admin.distribution.store') }}" method="POST" x-data="{ items: [{vegetable: 'Selada', qty: 10}] }">
                    @csrf
                    <div class="form-group">
                        <label>Mitra</label>
                        <select name="mitra_id" required>
                            @foreach($mitraUsers as $mitra)
                            <option value="{{ $mitra->id }}">{{ $mitra->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Item Distribusi</label>
                        <template x-for="(item, index) in items" :key="index">
                            <div class="flex gap-2" style="margin-bottom: 0.5rem;">
                                <select x-model="item.vegetable" style="padding: 0.5rem; border: 1px solid var(--gray-400); border-radius: var(--radius);">
                                    <option value="Selada">Selada</option>
                                    <option value="Pakcoy">Pakcoy</option>
                                    <option value="Kangkung">Kangkung</option>
                                    <option value="Bayam">Bayam</option>
                                </select>
                                <input type="number" x-model="item.qty" min="1" style="width: 100px; padding: 0.5rem; border: 1px solid var(--gray-400); border-radius: var(--radius);" placeholder="Qty">
                            </div>
                        </template>
                        <button type="button" @click="items.push({vegetable: 'Selada', qty: 10})" class="btn btn-sm" style="color: var(--danger);">+ Tambah Item</button>
                    </div>
                    <button type="submit" class="btn btn-danger">Distribusikan</button>
                </form>
            </div>

            <!-- Financial Tab -->
            <div x-show="activeTab === 'financial'">
                <h2 style="margin-bottom: 1.5rem;">Catatan Keuangan</h2>
                @if($financials->count() > 0)
                <div style="margin-bottom: 1.5rem; overflow-x: auto;">
                    <table class="financial-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Tipe</th>
                                <th style="text-align: right;">Jumlah</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($financials->take(10) as $fin)
                            <tr>
                                <td>{{ $fin->date->format('d M Y') }}</td>
                                <td>{{ $fin->category }}</td>
                                <td class="{{ $fin->type === 'income' ? 'income' : 'expense' }}">{{ $fin->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</td>
                                <td style="text-align: right; font-weight: 700;" class="{{ $fin->type === 'income' ? 'income' : 'expense' }}">Rp{{ number_format($fin->amount) }}</td>
                                <td>{{ $fin->description }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
                <form action="{{ route('admin.financial.store') }}" method="POST" class="financial-form">
                    @csrf
                    <div class="financial-form-grid">
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Kategori</label>
                            <input type="text" name="category" required placeholder="e.g. Penjualan Sayuran">
                        </div>
                        <div class="form-group">
                            <label>Tipe</label>
                            <select name="type" required>
                                <option value="income">Pemasukan</option>
                                <option value="expense">Pengeluaran</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jumlah (Rp)</label>
                            <input type="number" name="amount" min="0" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <input type="text" name="description" required>
                    </div>
                    <button type="submit" class="btn btn-danger">Simpan Catatan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
