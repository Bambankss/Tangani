@extends('layouts.app')

@section('title', 'Daftar Pelanggan — TANGANI')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card card-tangani p-4 p-md-5">
                <h1 class="h4 fw-bold mb-1">Daftar Akun Pelanggan</h1>
                <p class="small text-muted mb-4">Buat akun untuk menulis rating, ulasan, dan melaporkan ulasan yang melanggar aturan.</p>

                <form method="POST" action="{{ route('register.customer') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" required placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea name="address" rows="2" class="form-control" placeholder="Tidak wajib; lokasi pencarian dapat dipilih terpisah.">{{ old('address') }}</textarea>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kata Sandi</label>
                            <input type="password" name="password" class="form-control" required minlength="8">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                            <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-tangani py-2">Buat Akun Pelanggan</button>
                    </div>
                </form>

                <div class="text-center small text-muted mt-4">
                    Ingin menawarkan jasa perbaikan? <a href="{{ route('register.technician') }}" class="fw-semibold text-tangani text-decoration-none">Daftar sebagai Teknisi</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
