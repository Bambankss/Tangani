@extends('layouts.app')

@section('title', 'Atur Ulang Password — TANGANI')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card card-tangani p-4 p-md-5">
                <h1 class="h4 fw-bold mb-3">Buat Kata Sandi Baru</h1>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email', $email) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi Baru</label>
                        <input type="password" name="password" class="form-control" required minlength="8">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-tangani py-2">Simpan Kata Sandi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
