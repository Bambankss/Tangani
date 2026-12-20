@extends('layouts.app')

@section('title', ($isEdit ? 'Edit Layanan' : 'Tambah Layanan') . ' — TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('technician.partials.sidebar')
        </div>
        <div class="col-lg-9">
            @include('technician.partials.stepper')
            <div class="tgn-card p-4">
                <h1 class="h5 fw-bold mb-1">{{ $isEdit ? 'Edit Layanan' : 'Tambah Layanan Baru' }}</h1>
                <p class="small tgn-muted mb-4">Harga yang ditampilkan merupakan estimasi awal dari Anda.</p>

                <form method="POST" action="{{ $isEdit ? route('technician.services.update', $service) : route('technician.services.store') }}" enctype="multipart/form-data">
                    @csrf
                    @if($isEdit) @method('PUT') @endif

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Layanan</label>
                            <input type="text" name="name" value="{{ old('name', $service->name) }}" class="form-control" required placeholder="Contoh: Cuci AC Split 0.5–1 PK">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kategori / Subkategori</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Pilih kategori...</option>
                                @foreach($categories as $parent)
                                    <optgroup label="{{ $parent->name }}">
                                        @if($parent->activeChildren->isEmpty())
                                            <option value="{{ $parent->id }}" @selected(old('category_id', $service->category_id) == $parent->id)>{{ $parent->name }}</option>
                                        @else
                                            @foreach($parent->activeChildren as $child)
                                                <option value="{{ $child->id }}" @selected(old('category_id', $service->category_id) == $child->id)>{{ $child->name }}</option>
                                            @endforeach
                                        @endif
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Deskripsi Layanan <span class="tgn-muted fw-normal">(Opsional)</span></label>
                            <textarea name="description" rows="3" class="form-control">{{ old('description', $service->description) }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tipe Harga</label>
                            <select name="price_type" id="priceType" class="form-select" required>
                                @foreach(config('tangani.price_types') as $key => $label)
                                    <option value="{{ $key }}" @selected(old('price_type', $service->price_type) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold" id="priceMinLabel">Harga (Rp)</label>
                            <input type="number" name="price_min" value="{{ old('price_min', $service->price_min) }}" min="0" step="1000" class="form-control" required>
                        </div>
                        <div class="col-md-4" id="priceMaxWrapper">
                            <label class="form-label small fw-semibold">Harga Maksimum (Rp)</label>
                            <input type="number" name="price_max" id="priceMaxInput" value="{{ old('price_max', $service->price_max) }}" min="0" step="1000" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Satuan Harga</label>
                            <select name="price_unit" class="form-select" required>
                                @foreach(config('tangani.price_units') as $key => $label)
                                    <option value="{{ $key }}" @selected(old('price_unit', $service->price_unit ?: 'per kunjungan') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="is_available" value="1" id="isAvailable" @checked(old('is_available', $service->is_available))>
                                <label class="form-check-label small fw-medium" for="isAvailable">Layanan tersedia (tampilkan ke publik)</label>
                            </div>
                        </div>

                        @php
                            $remainingSlots = max(0, config('tangani.max_service_images', 3) - ($isEdit ? $service->images->count() : 0));
                        @endphp
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Gambar Layanan <span class="tgn-muted fw-normal">(Opsional, maks. {{ config('tangani.max_service_images', 3) }} gambar total)</span></label>
                            @if($remainingSlots > 0)
                                <input type="file" name="images[]" multiple accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                                <div class="form-text">Sisa slot: {{ $remainingSlots }} gambar. Format JPG/PNG/WebP, maks. 2 MB per file.</div>
                            @else
                                <div class="small tgn-muted">Batas maksimal 3 gambar telah tercapai. Hapus salah satu gambar di bawah untuk mengunggah baru.</div>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-tangani">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Layanan' }}</button>
                        <a href="{{ route('technician.services.index') }}" class="btn btn-tgn-ghost">Batal</a>
                    </div>
                </form>

                @if($isEdit && $service->images->isNotEmpty())
                    <hr class="border-tgn my-4">
                    <div class="small fw-semibold mb-2">Gambar Saat Ini</div>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach($service->images as $img)
                            <div class="tgn-inner-box p-2 text-center">
                                <img src="{{ $img->url }}" alt="" class="service-thumb mb-2 d-block">
                                <form method="POST" action="{{ route('technician.services.images.destroy', [$service, $img]) }}" data-confirm="Hapus gambar layanan ini?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-tgn-outline-dark btn-sm py-0 px-2">Hapus</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const typeSelect = document.getElementById('priceType');
    const maxWrap = document.getElementById('priceMaxWrapper');
    const maxInput = document.getElementById('priceMaxInput');
    const minLabel = document.getElementById('priceMinLabel');

    function syncPriceFields() {
        const type = typeSelect.value;
        if (type === 'range') {
            maxWrap.style.display = '';
            maxInput.required = true;
            minLabel.textContent = 'Harga Minimum (Rp)';
        } else if (type === 'starting_from') {
            maxWrap.style.display = 'none';
            maxInput.required = false;
            maxInput.value = '';
            minLabel.textContent = 'Mulai Dari (Rp)';
        } else {
            maxWrap.style.display = 'none';
            maxInput.required = false;
            maxInput.value = '';
            minLabel.textContent = 'Harga Tetap (Rp)';
        }
    }

    syncPriceFields();
    typeSelect.addEventListener('change', syncPriceFields);
});
</script>
@endpush
