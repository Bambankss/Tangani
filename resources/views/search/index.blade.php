@extends('layouts.app')

@section('title', 'Cari Teknisi — TANGANI Kota Bengkulu')

@section('content')
<div class="container py-4 py-md-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Cari Teknisi Lokal</h1>
            <p class="text-muted small mb-0">
                Menampilkan <strong>{{ $providers->total() }}</strong> penyedia jasa aktif di Kota Bengkulu
                @if($selectedVillageName) • Wilayah: <strong>{{ $selectedVillageName }}</strong>@endif
            </p>
        </div>
        <a href="{{ route('search.index') }}" class="btn btn-light border btn-sm">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
        </a>
    </div>

    <div class="row g-4">
        <!-- Sidebar Filters -->
        <div class="col-lg-3">
            <div class="card card-tangani p-3 p-md-4 sticky-lg-top" style="top: 84px; z-index: 10;">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-sliders me-1 text-tangani"></i> Filter Pencarian</h2>
                <form action="{{ route('search.index') }}" method="GET" id="filterForm">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Kunci</label>
                        <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Nama usaha / layanan...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <select name="category_id" id="categorySelect" class="form-select form-select-sm">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected($categoryId === $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Subkategori</label>
                        <select name="subcategory_id" id="subcategorySelect" class="form-select form-select-sm">
                            <option value="">Semua Subkategori</option>
                            @foreach($categories as $cat)
                                @foreach($cat->activeChildren as $child)
                                    <option value="{{ $child->id }}" data-parent="{{ $cat->id }}" @selected($subcategoryId === $child->id)>
                                        {{ $child->name }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kecamatan</label>
                        <select name="district_id" id="districtSelect" class="form-select form-select-sm">
                            <option value="">Semua Kecamatan</option>
                            @foreach($districts as $dist)
                                <option value="{{ $dist->id }}" @selected($districtId === $dist->id)>{{ $dist->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kelurahan</label>
                        <select name="village_id" id="villageSelect" class="form-select form-select-sm">
                            <option value="">Semua Kelurahan</option>
                            @foreach($districts as $dist)
                                @foreach($dist->villages as $vill)
                                    <option value="{{ $vill->id }}" data-district="{{ $dist->id }}" @selected($villageId === $vill->id)>
                                        {{ $vill->name }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Rentang Harga (Rp)</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" value="{{ $minPrice }}" min="0" step="1000" class="form-control form-control-sm" placeholder="Min">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" value="{{ $maxPrice }}" min="0" step="1000" class="form-control form-control-sm" placeholder="Maks">
                            </div>
                        </div>
                        <div class="form-text" style="font-size: 0.72rem;">Mendukung harga tetap, rentang, dan mulai dari.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Rating Minimum</label>
                        <select name="min_rating" class="form-select form-select-sm">
                            <option value="">Semua Rating (termasuk baru)</option>
                            <option value="4.5" @selected($minRating == 4.5)>≥ 4.5 bintang</option>
                            <option value="4.0" @selected($minRating == 4.0)>≥ 4.0 bintang</option>
                            <option value="3.0" @selected($minRating == 3.0)>≥ 3.0 bintang</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Urutkan</label>
                        <select name="sort" class="form-select form-select-sm">
                            <option value="relevance" @selected($sort === 'relevance')>Relevansi</option>
                            <option value="rating_desc" @selected($sort === 'rating_desc')>Rating Tertinggi</option>
                            <option value="price_asc" @selected($sort === 'price_asc')>Harga Terendah</option>
                            <option value="price_desc" @selected($sort === 'price_desc')>Harga Tertinggi</option>
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-tangani btn-sm">Terapkan Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results & Recommendations -->
        <div class="col-lg-9">
            @if($recommendations->isNotEmpty())
                <div class="rec-strip p-3 p-md-4 mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h2 class="h6 fw-bold text-tangani mb-0">
                                <i class="bi bi-stars me-1"></i> Rekomendasi untuk Anda
                            </h2>
                            <small class="text-muted">Berdasarkan kecocokan kategori, wilayah, harga, dan reputasi (maks. 5 teknisi).</small>
                        </div>
                    </div>
                    <div class="row g-3">
                        @foreach($recommendations as $rec)
                            <div class="col-md-6">
                                @include('partials.provider-card', ['provider' => $rec, 'score' => $rec->recommendation_score])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Hasil Pencarian</h2>
                <span class="small text-muted">Halaman {{ $providers->currentPage() }} dari {{ $providers->lastPage() }}</span>
            </div>

            @if($providers->isEmpty())
                <div class="card card-tangani p-5 text-center">
                    <i class="bi bi-search fs-1 text-muted mb-3"></i>
                    <h3 class="h6 fw-bold mb-1">Belum ada teknisi yang cocok</h3>
                    <p class="small text-muted mb-3">Coba longgarkan filter harga, pilih kecamatan yang lebih luas, atau reset pencarian.</p>
                    <a href="{{ route('search.index') }}" class="btn btn-outline-tangani btn-sm mx-auto">Tampilkan Semua Teknisi</a>
                </div>
            @else
                <div class="row g-3">
                    @foreach($providers as $provider)
                        <div class="col-md-6">
                            @include('partials.provider-card', ['provider' => $provider])
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $providers->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const catSelect = document.getElementById('categorySelect');
    const subSelect = document.getElementById('subcategorySelect');
    const distSelect = document.getElementById('districtSelect');
    const villSelect = document.getElementById('villageSelect');

    function filterOptions(parentSelect, childSelect, dataAttr) {
        const val = parentSelect.value;
        Array.from(childSelect.options).forEach((opt, idx) => {
            if (idx === 0) return;
            const match = !val || opt.dataset[dataAttr] === val;
            opt.hidden = !match;
            if (!match && opt.selected) {
                childSelect.value = '';
            }
        });
    }

    if (catSelect && subSelect) {
        filterOptions(catSelect, subSelect, 'parent');
        catSelect.addEventListener('change', () => filterOptions(catSelect, subSelect, 'parent'));
    }

    if (distSelect && villSelect) {
        filterOptions(distSelect, villSelect, 'district');
        distSelect.addEventListener('change', () => filterOptions(distSelect, villSelect, 'district'));
    }
});
</script>
@endpush
