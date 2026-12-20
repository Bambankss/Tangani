@extends('layouts.app')

@section('title', 'Wilayah Layanan — TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('technician.partials.sidebar')
        </div>
        <div class="col-lg-9">
            @include('technician.partials.stepper')
            <div class="tgn-card p-4">
                <h1 class="h5 fw-bold mb-1">Kelola Wilayah Layanan (Kota Bengkulu)</h1>
                <p class="small tgn-muted mb-4">Pilih seluruh kelurahan yang dapat Anda jangkau. Wilayah layanan terpisah dari alamat usaha Anda.</p>

                <form method="POST" action="{{ route('technician.areas.update') }}">
                    @csrf @method('PUT')
                    <div class="row g-3 mb-4">
                        @foreach($districts as $district)
                            <div class="col-md-6">
                                <div class="tgn-inner-box p-3 h-100">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold small tgn-text-deep">Kec. {{ $district->name }}</span>
                                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold toggle-district" data-district="{{ $district->id }}">
                                            Pilih semua
                                        </button>
                                    </div>
                                    <div class="d-flex flex-column gap-1">
                                        @foreach($district->villages as $village)
                                            <div class="form-check">
                                                <input class="form-check-input district-{{ $district->id }}" type="checkbox"
                                                       name="village_ids[]" value="{{ $village->id }}"
                                                       id="village-{{ $village->id }}"
                                                       @checked(in_array($village->id, $selectedIds, true))>
                                                <label class="form-check-label small" for="village-{{ $village->id }}">{{ $village->name }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="submit" class="btn btn-tangani">Simpan Wilayah Layanan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.toggle-district').forEach(btn => {
    btn.addEventListener('click', () => {
        const boxes = document.querySelectorAll('.district-' + btn.dataset.district);
        const allChecked = Array.from(boxes).every(b => b.checked);
        boxes.forEach(b => b.checked = !allChecked);
        btn.textContent = allChecked ? 'Pilih semua' : 'Batal semua';
    });
});
</script>
@endpush
