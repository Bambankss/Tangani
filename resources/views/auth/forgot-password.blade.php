@extends('layouts.app')

@section('title', 'Lupa Password — TANGANI')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="tgn-card p-4 p-md-5">
                <h1 class="h4 fw-bold mb-1">Reset Kata Sandi</h1>
                <p class="small tgn-muted mb-4">Masukkan email akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi.</p>

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-tangani py-2">Kirim Tautan Reset</button>
                    </div>
                </form>
                <div class="text-center small">
                    <a href="{{ route('login') }}" class="fw-medium text-decoration-none">Kembali ke halaman masuk</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
