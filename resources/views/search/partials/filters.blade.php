@php
    $suffix = $suffix ?? 'desktop';
@endphp
<form action="{{ route('search.index') }}" method="GET" class="tgn-filter-form" data-suffix="{{ $suffix }}">
    <div class="mb-3">
        <label class="form-label small fw-semibold">Kata Kunci</label>
        <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Nama usaha / layanan...">
    </div>

    <div class="mb-3">
        <label class="form-label small fw-semibold">Kategori</label>
        <select name="category_id" class="form-select form-select-sm js-category-select">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected($categoryId === $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label small fw-semibold">Subkategori</label>
        <select name="subcategory_id" class="form-select form-select-sm js-subcategory-select">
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
        <select name="district_id" class="form-select form-select-sm js-district-select">
            <option value="">Semua Kecamatan</option>
            @foreach($districts as $dist)
                <option value="{{ $dist->id }}" @selected($districtId === $dist->id)>{{ $dist->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label small fw-semibold">Kelurahan</label>
        <select name="village_id" class="form-select form-select-sm js-village-select">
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
        <div class="form-text">Mendukung harga tetap, rentang, dan mulai dari.</div>
    </div>

    <div class="mb-3">
        <label class="form-label small fw-semibold d-block">Rating Minimum</label>
        <div class="d-flex flex-wrap gap-1 rating-pill-group">
            @foreach(['' => 'Semua', '3.0' => '≥ 3.0', '4.0' => '≥ 4.0', '4.5' => '≥ 4.5'] as $val => $label)
                <input type="radio" class="btn-check" name="min_rating" id="rating-{{ $suffix }}-{{ $val ?: 'all' }}" value="{{ $val }}" @checked((string) $minRating === $val)>
                <label class="btn" for="rating-{{ $suffix }}-{{ $val ?: 'all' }}">{{ $label }}</label>
            @endforeach
        </div>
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

    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-tangani btn-sm">Terapkan Filter</button>
        <a href="{{ route('search.index') }}" class="btn btn-tgn-ghost btn-sm">Reset Filter</a>
    </div>
</form>
