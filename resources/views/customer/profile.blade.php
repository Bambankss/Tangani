@extends('layouts.app')

@section('title', 'Edit Profil Pelanggan — TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('customer.partials.sidebar')
        </div>
        <div class="col-lg-9">
            <div class="card card-tangani p-4">
                <h1 class="h5 fw-bold mb-1">Edit Profil Pelanggan</h1>
                <p class="small text-muted mb-4">Alamat bersifat opsional; Anda tetap bebas memilih wilayah pencarian kapan saja.</p>

                <form method="POST" action="{{ route('customer.profile.update') }}">
                    @csrf @method('PUT')
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat <span class="text-muted fw-normal">(Opsional)</span></label>
                            <textarea name="address" rows="3" class="form-control">{{ old('address', $user->address) }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-tangani">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
