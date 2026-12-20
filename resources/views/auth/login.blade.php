@extends('layouts.app')

@section('title', 'Masuk — TANGANI')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card card-tangani p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="brand-mark mx-auto mb-3" style="width: 48px; height: 48px; font-size: 1.4rem;"><i class="bi bi-wrench-adjustable"></i></span>
                    <h1 class="h4 fw-bold mb-1">Masuk ke TANGANI</h1>
                    <p class="small text-muted mb-0">Kelola ulasan, profil teknisi, atau administrasi platform.</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus placeholder="nama@email.com">
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-semibold mb-0">Kata Sandi</label>
                            <a href="{{ route('password.request') }}" class="small text-tangani text-decoration-none">Lupa password?</a>
                        </div>
                        <input type="password" name="password" class="form-control" required placeholder="••••••••">
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-tangani py-2">Masuk</button>
                    </div>
                </form>

                <hr class="my-3">
                <div class="text-center small text-muted">
                    Belum punya akun?
                    <div class="d-flex justify-content-center gap-3 mt-2">
                        <a href="{{ route('register.customer') }}" class="fw-semibold text-tangani text-decoration-none">Daftar Pelanggan</a>
                        <span class="text-muted">•</span>
                        <a href="{{ route('register.technician') }}" class="fw-semibold text-tangani text-decoration-none">Daftar Teknisi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
