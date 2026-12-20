@extends('layouts.app')

@section('title', 'Edit Profil Usaha — TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('technician.partials.sidebar')
        </div>
        <div class="col-lg-9">
            @include('technician.partials.stepper')
            <div class="tgn-card p-4">
                <h1 class="h5 fw-bold mb-1">Edit Profil Usaha & Foto</h1>
                <p class="small tgn-muted mb-4">Informasi lokasi usaha dan wilayah layanan dikelola secara terpisah.</p>

                <form method="POST" action="{{ route('technician.profile.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="mb-4 p-3 tgn-inner-box d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                        @if($provider->photo_url)
                            <img src="{{ $provider->photo_url }}" alt="{{ $provider->business_name }}" class="provider-avatar provider-avatar-lg">
                        @else
                            <div class="provider-avatar provider-avatar-lg"><i class="bi bi-camera"></i></div>
                        @endif
                        <div class="flex-grow-1">
                            <label class="form-label small fw-semibold mb-1">Foto Profil / Logo Usaha</label>
                            <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                            <div class="form-text">Format JPG, PNG, atau WebP. Maksimal 2 MB.</div>
                            @if($provider->photo_path)
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="remove_photo" value="1" id="removePhoto">
                                    <label class="form-check-label small fw-semibold" for="removePhoto">Hapus foto saat ini</label>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Nama Usaha / Teknisi</label>
                            <input type="text" name="business_name" value="{{ old('business_name', $provider->business_name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Jam Operasional</label>
                            <input type="text" name="operating_hours" value="{{ old('operating_hours', $provider->operating_hours) }}" class="form-control" placeholder="Senin–Sabtu, 08:00–17:00">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Deskripsi Profil</label>
                            <textarea name="description" rows="4" class="form-control" required>{{ old('description', $provider->description) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kelurahan Lokasi Usaha</label>
                            <select name="village_id" class="form-select" required>
                                <option value="">Pilih kelurahan...</option>
                                @foreach($villages as $districtName => $items)
                                    <optgroup label="Kec. {{ $districtName }}">
                                        @foreach($items as $v)
                                            <option value="{{ $v->id }}" @selected(old('village_id', $provider->village_id) == $v->id)>{{ $v->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Alamat Usaha</label>
                            <input type="text" name="business_address" value="{{ old('business_address', $provider->business_address) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor Telepon Kontak</label>
                            <input type="text" name="contact_phone" value="{{ old('contact_phone', $provider->contact_phone) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor WhatsApp <span class="tgn-muted fw-normal">(Opsional)</span></label>
                            <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $provider->whatsapp_number) }}" class="form-control" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Latitude <span class="tgn-muted fw-normal">(Opsional)</span></label>
                            <input type="text" name="latitude" value="{{ old('latitude', $provider->latitude) }}" class="form-control" placeholder="-3.792845">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Longitude <span class="tgn-muted fw-normal">(Opsional)</span></label>
                            <input type="text" name="longitude" value="{{ old('longitude', $provider->longitude) }}" class="form-control" placeholder="102.260764">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-tangani">Simpan Profil Usaha</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
