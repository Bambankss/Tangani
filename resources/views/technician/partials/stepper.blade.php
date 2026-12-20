@if(!empty($techProgress))
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small fw-bold tgn-text-deep">
            <i class="bi bi-list-check me-1"></i>Kelengkapan Profil Usaha ({{ $techProgress['ready_score'] }}/3 langkah)
        </span>
        <span class="small tgn-muted">
            @if($techProgress['ready_score'] === 3)
                Lengkap
            @else
                Lengkapi untuk hasil pencarian maksimal
            @endif
        </span>
    </div>
    <div class="tech-stepper">
        <a href="{{ route('technician.profile.edit') }}"
           class="tech-step-item {{ request()->routeIs('technician.profile.*') ? 'active' : '' }} {{ $techProgress['profile_complete'] ? 'done' : '' }}">
            <span class="tech-step-num">
                @if($techProgress['profile_complete'])<i class="bi bi-check-lg"></i>@else 1 @endif
            </span>
            <span class="min-w-0">
                <span class="fw-bold small d-block text-truncate">1. Profil & Kontak</span>
                <span class="tech-step-meta">{{ $techProgress['profile_complete'] ? 'Sudah lengkap' : 'Perlu dilengkapi' }}</span>
            </span>
        </a>

        <a href="{{ route('technician.services.index') }}"
           class="tech-step-item {{ request()->routeIs('technician.services.*') ? 'active' : '' }} {{ $techProgress['services_count'] > 0 ? 'done' : '' }}">
            <span class="tech-step-num">
                @if($techProgress['services_count'] > 0)<i class="bi bi-check-lg"></i>@else 2 @endif
            </span>
            <span class="min-w-0">
                <span class="fw-bold small d-block text-truncate">2. Layanan & Harga</span>
                <span class="tech-step-meta">{{ $techProgress['services_count'] }} layanan aktif</span>
            </span>
        </a>

        <a href="{{ route('technician.areas.edit') }}"
           class="tech-step-item {{ request()->routeIs('technician.areas.*') ? 'active' : '' }} {{ $techProgress['areas_count'] > 0 ? 'done' : '' }}">
            <span class="tech-step-num">
                @if($techProgress['areas_count'] > 0)<i class="bi bi-check-lg"></i>@else 3 @endif
            </span>
            <span class="min-w-0">
                <span class="fw-bold small d-block text-truncate">3. Wilayah Layanan</span>
                <span class="tech-step-meta">{{ $techProgress['areas_count'] }} kelurahan dipilih</span>
            </span>
        </a>
    </div>
</div>
@endif
