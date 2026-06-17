@extends('layouts.app')

@section('title', 'Masuk - JUF')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('body')
<div class="auth-layout">
    <div class="auth-container">
        <div class="auth-header">
            <h1 class="auth-logo">🌿 JUF</h1>
            <p class="auth-subtitle">Masuk ke akun Anda</p>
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

        @if(session('success'))
        <div class="auth-alert auth-alert-success">
            {{ session('success') }}
        </div>
        @endif

        <div class="auth-card">
            <form method="POST" action="{{ route('login.post') }}" class="auth-form">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required>
                </div>

                <div class="form-group">
                    <label>Kata Sandi</label>
                    <input type="password" name="password" placeholder="Masukkan kata sandi" required>
                </div>

                <button type="submit" class="auth-btn">Masuk</button>
            </form>

            <div class="auth-footer">
                <p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
            </div>
        </div>

        <a href="{{ route('home') }}" class="auth-back">← Kembali ke Beranda</a>
    </div>
</div>
@endsection
