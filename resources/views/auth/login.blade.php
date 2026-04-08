@extends('layouts.app')

@section('title', 'Login - Sistem Pakar Kesehatan')

@section('styles')
<style>
    .login-section {
        min-height: 80vh;
        display: flex;
        align-items: center;
        position: relative;
    }

    .login-section::before {
        content: "";
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-image: url('{{ asset("gambar/indraskincare.png") }}');
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        opacity: 0.3;
        z-index: -1;
    }

    .login-card {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 15px;
        box-shadow: 0 20px 20px rgba(88, 224, 255, 0.2);
        max-width: 360px;
        margin: 0 auto;
        overflow: hidden;
    }

    .login-header {
        background-color: #216f7b;
        padding: 1.5rem;
        text-align: center;
        color: white;
        border-radius: 10px 10px 0 0;
    }

    .login-body {
        padding: 1.5rem;
    }

    .form-control {
        border-radius: 8px;
        padding: 10px 14px;
        border: 2px solid #e2e8f0;
    }

    .form-control:focus {
        border-color: #216f7b;
        box-shadow: 0 0 0 3px rgba(33, 111, 123, 0.15);
    }

    .btn-login {
        background-color: #216f7b;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-login:hover {
        background-color: #357589;
        color: #fff;
    }
</style>
@endsection

@section('content')
<section class="login-section">
    <div class="container">
        <div class="login-card fade-in">
            <div class="login-header">
                <strong style="font-size:1.2rem;">LOGIN</strong>
            </div>
            <div class="login-body">
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                        <strong>Login Gagal</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" class="form-control" name="username" autocomplete="off" required
                            value="{{ old('username') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" name="password" autocomplete="off" required>
                    </div>
                    <button type="submit" class="btn btn-login w-100 mb-2">Login</button>
                    <button type="button" class="btn btn-danger w-100" onclick="window.location.href='{{ route('home') }}'">Batal</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
