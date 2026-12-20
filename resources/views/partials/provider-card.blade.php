@php
    $initials = collect(explode(' ', trim($provider->business_name)))
        ->filter()
        ->take(2)
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');
    $services = $provider->availableServices;
    $lowestService = $services->sortBy('price_min')->first();
    $primaryCategory = $lowestService?->category;
    $serviceNames = $services->pluck('name')->filter()->values();
    $areaDistricts = $provider->serviceAreas->pluck('district.name')->filter()->unique()->values();
    $extraVillages = max(0, $provider->serviceAreas->count() - 2);
    $isRecommended = isset($score);
@endphp
<div class="tgn-card hover-lift h-100 d-flex flex-column position-relative {{ $isRecommended ? 'tgn-card-recommended' : '' }}">
    @if($isRecommended)
        <div class="tgn-rec-ribbon">
            <span><i class="bi bi-stars me-1"></i>Direkomendasikan</span>
            <span class="tgn-rec-ribbon-score">Skor {{ number_format($score, 0) }}/100</span>
        </div>
    @endif

    <div class="card-body d-flex flex-column p-3 p-md-4 flex-grow-1">
        <div class="d-flex align-items-start gap-3 mb-3">
            @if($provider->photo_url)
                <img src="{{ $provider->photo_url }}" alt="{{ $provider->business_name }}" class="provider-avatar">
            @else
                <div class="provider-avatar">{{ $initials }}</div>
            @endif
            <div class="flex-grow-1 min-w-0">
                <h3 class="h6 fw-bold mb-1 text-truncate">
                    <a href="{{ route('providers.show', $provider->slug) }}" class="text-decoration-none stretched-link" style="color: var(--tgn-abyss);">
                        {{ $provider->business_name }}
                    </a>
                </h3>
                @if($primaryCategory)
                    <div class="mb-2">
                        <span class="tgn-chip" style="font-size: 0.72rem; padding: 0.16rem 0.55rem;">
                            {{ $primaryCategory->name }}
                        </span>
                    </div>
                @endif
                <div class="small d-flex align-items-center gap-1 flex-wrap">
                    @if($provider->rating_count > 0)
                        @include('partials.rating-stars', ['rating' => $provider->rating_avg])
                        <span class="fw-bold">{{ number_format($provider->rating_avg, 1) }}</span>
                        <span class="tgn-muted">({{ $provider->rating_count }} ulasan)</span>
                    @else
                        <span class="badge badge-tgn-draft rounded-pill px-2 py-1" style="font-size: 0.71rem;">
                            <i class="bi bi-stars me-1"></i>Teknisi Baru • Belum ada ulasan
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="small d-flex flex-column gap-1 py-2 border-top border-bottom border-tgn mb-3">
            <div class="text-truncate">
                <span class="fw-semibold">Layanan:</span>
                <span class="tgn-muted">
                    @if($serviceNames->isNotEmpty())
                        {{ $serviceNames->take(2)->implode(', ') }}@if($serviceNames->count() > 2) (+{{ $serviceNames->count() - 2 }} lainnya)@endif
                    @else
                        Lihat detail profil
                    @endif
                </span>
            </div>
            <div class="text-truncate">
                <span class="fw-semibold">Wilayah:</span>
                <span class="tgn-muted">
                    @if($areaDistricts->isNotEmpty())
                        {{ $areaDistricts->take(2)->implode(', ') }}@if($extraVillages > 0) (+{{ $extraVillages }} kelurahan)@endif
                    @else
                        {{ $provider->village?->district?->name ?? 'Kota Bengkulu' }}
                    @endif
                </span>
            </div>
        </div>

        <div class="mt-auto d-flex align-items-end justify-content-between gap-2">
            <div>
                @if($lowestService)
                    <div class="tgn-muted" style="font-size: 0.72rem;">Mulai dari</div>
                    <div class="tgn-price fs-6 lh-sm">
                        Rp {{ number_format($lowestService->price_min, 0, ',', '.') }}
                        <span class="small fw-normal tgn-muted">/ {{ str_replace('per ', '', $lowestService->price_unit) }}</span>
                    </div>
                @else
                    <span class="small tgn-muted">Info harga di profil</span>
                @endif
            </div>
            <span class="btn btn-outline-tangani btn-sm px-3 flex-shrink-0">
                Lihat Profil <i class="bi bi-arrow-right ms-1"></i>
            </span>
        </div>
    </div>
</div>
