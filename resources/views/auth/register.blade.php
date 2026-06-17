@extends('layouts.app')

@section('title', 'Daftar - JUF')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('body')
<div class="auth-layout">
    <div class="auth-container">
        <div class="auth-header">
            <h1 class="auth-logo">🌿 JUF</h1>
            <p class="auth-subtitle">Buat Akun Baru</p>
        </div>

        @if($errors->any())
        <div class="auth-alert auth-alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="auth-card">
            <form method="POST" action="{{ route('register.post') }}" class="auth-form">
                @csrf
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required>
                </div>

                <div class="form-group">
                    <label>Tipe Pelanggan</label>
                    <select name="customer_type" required>
                        <option value="">-- Pilih Tipe --</option>
                        <option value="Reguler" {{ old('customer_type') == 'Reguler' ? 'selected' : '' }}>Reguler</option>
                        <option value="Katering" {{ old('customer_type') == 'Katering' ? 'selected' : '' }}>Katering</option>
                        <option value="Mitra" {{ old('customer_type') == 'Mitra' ? 'selected' : '' }}>Mitra</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="address" placeholder="Masukkan alamat lengkap">{{ old('address') }}</textarea>
                </div>

                <div class="auth-form-row">
                    <div class="form-group">
                        <label>Kecamatan</label>
                        <input type="text" name="subdistrict" value="{{ old('subdistrict', 'Jatinangor') }}">
                    </div>
                    <div class="form-group">
                        <label>Kota</label>
                        <input type="text" name="city" value="{{ old('city', 'Sumedang') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label>Kata Sandi</label>
                    <input type="password" name="password" placeholder="Masukkan kata sandi" required>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required>
                </div>

                <button type="submit" class="auth-btn">Daftar</button>
            </form>

            <div class="auth-footer">
                <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
            </div>
        </div>

        <a href="{{ route('home') }}" class="auth-back">← Kembali ke Beranda</a>
    </div>
</div>
@endsection
