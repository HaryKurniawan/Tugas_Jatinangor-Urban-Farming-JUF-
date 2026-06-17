@extends('layouts.app')

@section('title', 'Dashboard Pemilik - JUF')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/owner.css') }}">
@endpush

@section('body')
<div class="owner-layout">
    <!-- Owner Navbar -->
    <nav class="owner-nav">
        <div class="container">
            <div class="owner-brand">
                <span>🌿 JUF Owner</span>
                <span class="owner-badge">Pemilik</span>
            </div>
            <div class="navbar-nav">
                <span>{{ $user->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-secondary btn-sm" style="background: white; color: #9b59b6;">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container" style="padding: 2rem 1.5rem;">
        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="summary-card">
                <h3>Total Pendapatan</h3>
                <p class="amount income">Rp{{ number_format($totalIncome) }}</p>
            </div>
            <div class="summary-card">
                <h3>Total Pengeluaran</h3>
                <p class="amount expense">Rp{{ number_format($totalExpense) }}</p>
            </div>
            <div class="summary-card">
                <h3>Laba Bersih</h3>
                <p class="amount {{ $netProfit >= 0 ? 'profit' : 'negative' }}">Rp{{ number_format($netProfit) }}</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-grid">
            <!-- Vegetable Popularity -->
            <div class="chart-card">
                <h3>Popularitas Sayuran</h3>
                <div class="veg-popularity-list">
                    @foreach($vegPopularity as $veg)
                    <div class="veg-item">
                        <div class="veg-item-header">
                            <span class="veg-item-name">{{ $veg['name'] }}</span>
                            <span class="veg-item-value">{{ $veg['value'] }} kemasan</span>
                        </div>
                        <div class="veg-progress">
                            <div class="veg-progress-bar" style="width: {{ $veg['value'] > 0 ? ($veg['value'] / max($vegPopularity->pluck('value')->max(), 1) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Mitra Performance -->
            <div class="chart-card">
                <h3>Performa Mitra</h3>
                <div class="mitra-list">
                    @foreach($mitraPerformance as $mitra)
                    <div class="mitra-card">
                        <h4>{{ $mitra['name'] }}</h4>
                        <div class="mitra-stats">
                            <span class="mitra-sold">Terjual: {{ $mitra['Terjual'] }}</span>
                            <span class="mitra-returned">Retur: {{ $mitra['Retur'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Financial Timeline -->
        <div class="chart-card" style="margin-bottom: 2rem;">
            <h3>Tren Keuangan</h3>
            <div style="overflow-x: auto;">
                <table class="timeline-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th style="text-align: right;">Pendapatan</th>
                            <th style="text-align: right;">Pengeluaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($timelineData as $day)
                        <tr>
                            <td>{{ $day['date'] }}</td>
                            <td style="text-align: right;" class="timeline-income">Rp{{ number_format($day['Pendapatan']) }}</td>
                            <td style="text-align: right;" class="timeline-expense">Rp{{ number_format($day['Pengeluaran']) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="recent-orders">
            <h3>Pesanan Terbaru</h3>
            @if($orders->count() > 0)
            <div class="order-list">
                @foreach($orders->take(10) as $order)
                <div class="order-item">
                    <div class="order-item-info">
                        <h4>{{ $order->invoice_number }}</h4>
                        <p>{{ $order->customer_name }} ({{ $order->customer_type }})</p>
                    </div>
                    <div class="order-item-right">
                        <p class="order-item-total">Rp{{ number_format($order->total_payment) }}</p>
                        <span class="order-status {{ $order->status === 'Selesai' ? 'status-completed' : 'status-pending' }}">
                            {{ $order->status }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p style="text-align: center; color: var(--gray-700); padding: 2rem;">Belum ada pesanan</p>
            @endif
        </div>
    </div>
</div>
@endsection
