@extends('layouts.app')

@section('title', 'Jelajahi Teknisi — TANGANI Kota Bengkulu')

@section('content')
<div class="container py-4 py-md-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Jelajahi Teknisi Lokal</h1>
            <p class="tgn-muted small mb-0">
                Menampilkan <strong>{{ $providers->total() }}</strong> penyedia jasa aktif di Kota Bengkulu
                @if($selectedVillageName) • Wilayah: <strong>{{ $selectedVillageName }}</strong>@endif
            </p>
        </div>
        <div class="d-flex gap-2">
            <!-- Mobile Offcanvas Filter Trigger -->
            <button class="btn btn-tangani btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileFilterDrawer" aria-controls="mobileFilterDrawer">
                <i class="bi bi-sliders me-1"></i> Filter & Urutkan
            </button>
            <a href="{{ route('search.index') }}" class="btn btn-tgn-ghost btn-sm">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Desktop Sticky Faceted Filter Sidebar -->
        <div class="col-lg-3 d-none d-lg-block">
            <div class="tgn-card p-3 p-md-4 sticky-lg-top" style="top: 86px; z-index: 10;">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-sliders me-1 tgn-text-deep"></i> Filter Pencarian</h2>
                @include('search.partials.filters', ['suffix' => 'desktop'])
            </div>
        </div>

        <!-- Results & Recommendations -->
        <div class="col-lg-9">
            @if($recommendations->isNotEmpty())
                <div class="rec-strip p-3 p-md-4 mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                        <div>
                            <h2 class="h6 fw-bold mb-0 tgn-text-abyss">
                                <i class="bi bi-stars me-1 tgn-text-deep"></i> Rekomendasi untuk Anda
                            </h2>
                            <small class="tgn-muted">Berdasarkan kecocokan kategori, wilayah, harga, dan reputasi (maks. 5 teknisi).</small>
                        </div>
                        <span class="badge-tgn-recommended"><i class="bi bi-sliders"></i> Rule-Based</span>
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

            <!-- Sort Bar -->
            <div class="tgn-card px-3 py-2 mb-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <div class="small fw-semibold">
                    Hasil Pencarian <span class="tgn-muted fw-normal">• Halaman {{ $providers->currentPage() }} dari {{ max(1, $providers->lastPage()) }}</span>
                </div>
                <form action="{{ route('search.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    @foreach(request()->except('sort', 'page') as $key => $val)
                        @if(is_scalar($val) && $val !== '')
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endif
                    @endforeach
                    <label for="quickSort" class="small tgn-muted text-nowrap mb-0">Urutkan:</label>
                    <select id="quickSort" name="sort" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                        <option value="relevance" @selected($sort === 'relevance')>Relevansi</option>
                        <option value="rating_desc" @selected($sort === 'rating_desc')>Rating Tertinggi</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Harga Terendah</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Harga Tertinggi</option>
                    </select>
                </form>
            </div>

            @if($providers->isEmpty())
                <div class="tgn-card p-5 text-center">
                    <i class="bi bi-search fs-1 tgn-text-deep mb-3 d-block"></i>
                    <h3 class="h6 fw-bold mb-1">Belum ada teknisi yang cocok</h3>
                    <p class="small tgn-muted mb-3">Coba longgarkan filter harga, pilih kecamatan yang lebih luas, atau reset pencarian Anda.</p>
                    <a href="{{ route('search.index') }}" class="btn btn-outline-tangani btn-sm">Reset Filter & Lihat Semua</a>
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

<!-- Mobile Offcanvas Filter Drawer -->
<div class="offcanvas offcanvas-start offcanvas-tangani" tabindex="-1" id="mobileFilterDrawer" aria-labelledby="mobileFilterDrawerLabel">
    <div class="offcanvas-header border-bottom border-tgn">
        <h5 class="offcanvas-title h6 fw-bold mb-0" id="mobileFilterDrawerLabel">
            <i class="bi bi-sliders me-1 tgn-text-deep"></i> Filter & Urutkan
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body">
        @include('search.partials.filters', ['suffix' => 'mobile'])
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    function bindDependent(parentEl, childEl, dataAttr) {
        if (!parentEl || !childEl) return;
        const apply = () => {
            const val = parentEl.value;
            Array.from(childEl.options).forEach((opt, idx) => {
                if (idx === 0) return;
                const match = !val || opt.dataset[dataAttr] === val;
                opt.hidden = !match;
                if (!match && opt.selected) childEl.value = '';
            });
        };
        apply();
        parentEl.addEventListener('change', apply);
    }

    document.querySelectorAll('.tgn-filter-form').forEach(form => {
        bindDependent(form.querySelector('.js-category-select'), form.querySelector('.js-subcategory-select'), 'parent');
        bindDependent(form.querySelector('.js-district-select'), form.querySelector('.js-village-select'), 'district');
    });
});
</script>
@endpush
