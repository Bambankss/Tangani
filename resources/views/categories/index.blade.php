@extends('layouts.app')

@section('title', 'Kategori Layanan — TANGANI')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Kategori & Subkategori Layanan</h1>
        <p class="tgn-muted mb-0">Temukan teknisi lokal di Kota Bengkulu berdasarkan jenis pekerjaan yang Anda butuhkan.</p>
    </div>

    <div class="row g-4">
        @foreach($categories as $category)
            <div class="col-md-6 col-lg-4">
                <div class="tgn-card h-100 p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="category-icon flex-shrink-0">
                            <i class="bi {{ $category->icon ?: 'bi-tools' }}"></i>
                        </div>
                        <div>
                            <h2 class="h6 fw-bold mb-0">
                                <a href="{{ route('search.index', ['category_id' => $category->id]) }}" class="text-decoration-none" style="color: var(--tgn-abyss);">
                                    {{ $category->name }}
                                </a>
                            </h2>
                            <small class="tgn-muted">{{ $category->activeChildren->count() }} subkategori</small>
                        </div>
                    </div>
                    <p class="small tgn-muted mb-3">{{ $category->description }}</p>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($category->activeChildren as $child)
                            <a href="{{ route('search.index', ['category_id' => $category->id, 'subcategory_id' => $child->id]) }}"
                               class="tgn-chip text-decoration-none">
                                {{ $child->name }}
                                @if($child->providers_count > 0)
                                    <span class="opacity-75">({{ $child->providers_count }})</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
