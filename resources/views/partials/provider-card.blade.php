@php
    $initials = collect(explode(' ', trim($provider->business_name)))
        ->filter()
        ->take(2)
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');
    $services = $provider->availableServices;
    $lowestService = $services->sortBy('price_min')->first();
    $primaryCategory = $lowestService?->category;
    $districtNames = $provider->serviceAreas->pluck('district.name')->filter()->unique()->values();
@endphp
<div class="card card-tangani hover-lift h-100">
    <div class="card-body d-flex flex-column p-3 p-md-4">
        <div class="d-flex align-items-start gap-3 mb-3">
            @if($provider->photo_url)
                <img src="{{ $provider->photo_url }}" alt="{{ $provider->business_name }}" class="provider-avatar">
            @else
                <div class="provider-avatar">{{ $initials }}</div>
            @endif
            <div class="flex-grow-1 min-w-0">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <h5 class="h6 fw-bold mb-1 text-truncate">
                        <a href="{{ route('providers.show', $provider->slug) }}" class="text-decoration-none text-dark stretched-link">
                            {{ $provider->business_name }}
                        </a>
                    </h5>
                    @if(isset($score))
                        <span class="badge badge-soft-primary flex-shrink-0" title="Skor relevansi rekomendasi">
                            <i class="bi bi-stars me-1"></i>{{ number_format($score, 0) }}
                        </span>
                    @endif
                </div>
                @if($primaryCategory)
                    <div class="small text-tangani fw-medium mb-1">
                        {{ $primaryCategory->name }}
                        @if($services->count() > 1)
                            <span class="text-muted fw-normal">• {{ $services->count() }} layanan</span>
                        @endif
                    </div>
                @endif
                <div class="small d-flex align-items-center gap-1 flex-wrap">
                    @if($provider->rating_count > 0)
                        @include('partials.rating-stars', ['rating' => $provider->rating_avg])
                        <span class="fw-semibold text-dark">{{ number_format($provider->rating_avg, 1) }}</span>
                        <span class="text-muted">({{ $provider->rating_count }} ulasan)</span>
                    @else
                        <span class="badge badge-soft-secondary fw-medium">
                            <i class="bi bi-stars me-1"></i>Teknisi baru • Belum ada ulasan
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <p class="small text-muted line-clamp-2 mb-3">{{ $provider->description }}</p>

        <div class="mt-auto pt-3 border-top d-flex flex-column gap-2">
            <div class="d-flex align-items-center justify-content-between gap-2 small">
                <span class="text-muted text-truncate">
                    <i class="bi bi-geo-alt text-tangani me-1"></i>
                    @if($districtNames->isNotEmpty())
                        {{ $districtNames->take(2)->implode(', ') }}@if($districtNames->count() > 2) +{{ $districtNames->count() - 2 }}@endif
                    @else
                        {{ $provider->village?->district?->name ?? 'Kota Bengkulu' }}
                    @endif
                </span>
            </div>
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div>
                    @if($lowestService)
                        <div class="text-muted" style="font-size: 0.72rem;">Mulai dari</div>
                        <div class="fw-bold text-tangani">
                            Rp {{ number_format($lowestService->price_min, 0, ',', '.') }}
                            <span class="small text-muted fw-normal">/ {{ str_replace('per ', '', $lowestService->price_unit) }}</span>
                        </div>
                    @else
                        <span class="small text-muted">Info harga di profil</span>
                    @endif
                </div>
                <span class="btn btn-outline-tangani btn-sm rounded-pill px-3">Lihat Profil</span>
            </div>
        </div>
    </div>
</div>
