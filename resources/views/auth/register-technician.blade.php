@extends('layouts.app')

@section('title', 'Daftar Teknisi — TANGANI')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="tgn-card p-4 p-md-5">
                <h1 class="h4 fw-bold mb-1">Daftarkan Usaha Teknisi Anda</h1>
                <p class="small tgn-muted mb-4">Profil Anda dapat langsung dipublikasikan tanpa menunggu persetujuan admin. Setelah mendaftar, Anda dapat menambahkan layanan, harga, gambar, dan wilayah layanan.</p>

                <form method="POST" action="{{ route('register.technician') }}">
                    @csrf
                    <h2 class="h6 fw-bold tgn-text-deep border-bottom border-tgn pb-2 mb-3">1. Informasi Akun</h2>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Pemilik / Teknisi</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor Telepon Akun</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" required placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Email Login</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kata Sandi</label>
                            <input type="password" name="password" class="form-control" required minlength="8">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                            <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                        </div>
                    </div>

                    <h2 class="h6 fw-bold tgn-text-deep border-bottom border-tgn pb-2 mb-3 mt-4">2. Profil Usaha / Penyedia Jasa</h2>
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Nama Usaha / Teknisi</label>
                            <input type="text" name="business_name" value="{{ old('business_name') }}" class="form-control" required placeholder="Contoh: Sejuk Rafflesia AC">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Jam Operasional <span class="tgn-muted fw-normal">(Opsional)</span></label>
                            <input type="text" name="operating_hours" value="{{ old('operating_hours') }}" class="form-control" placeholder="Senin–Sabtu, 08:00–17:00">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Deskripsi Profil</label>
                            <textarea name="description" rows="3" class="form-control" required placeholder="Jelaskan pengalaman dan keahlian layanan Anda...">{{ old('description') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kelurahan Lokasi Usaha</label>
                            <select name="village_id" class="form-select" required>
                                <option value="">Pilih kelurahan...</option>
                                @foreach($villages as $districtName => $items)
                                    <optgroup label="Kec. {{ $districtName }}">
                                        @foreach($items as $v)
                                            <option value="{{ $v->id }}" @selected(old('village_id') == $v->id)>{{ $v->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Alamat Usaha</label>
                            <input type="text" name="business_address" value="{{ old('business_address') }}" class="form-control" required placeholder="Jl. ... No. ...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Telepon Kontak Publik</label>
                            <input type="text" name="contact_phone" value="{{ old('contact_phone') }}" class="form-control" required placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor WhatsApp <span class="tgn-muted fw-normal">(Opsional)</span></label>
                            <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" class="form-control" placeholder="Otomatis sama jika dikosongkan">
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="publish_now" value="1" id="publishNow" @checked(old('publish_now', true))>
                        <label class="form-check-label small" for="publishNow">
                            Langsung publikasikan profil setelah mendaftar (dapat diubah ke draft kapan saja)
                        </label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-tangani py-2">Daftar & Lanjutkan Tambah Layanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
