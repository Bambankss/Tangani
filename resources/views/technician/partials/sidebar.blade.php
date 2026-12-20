<div class="card card-tangani p-3">
    <div class="small text-muted fw-semibold px-2 mb-2">Panel Teknisi</div>
    <nav class="nav flex-column panel-nav">
        <a class="nav-link {{ request()->routeIs('technician.dashboard') ? 'active' : '' }}" href="{{ route('technician.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i>Ringkasan
        </a>
        <a class="nav-link {{ request()->routeIs('technician.profile.*') ? 'active' : '' }}" href="{{ route('technician.profile.edit') }}">
            <i class="bi bi-shop me-2"></i>Profil Usaha & Foto
        </a>
        <a class="nav-link {{ request()->routeIs('technician.services.*') ? 'active' : '' }}" href="{{ route('technician.services.index') }}">
            <i class="bi bi-list-check me-2"></i>Layanan & Harga
        </a>
        <a class="nav-link {{ request()->routeIs('technician.areas.*') ? 'active' : '' }}" href="{{ route('technician.areas.edit') }}">
            <i class="bi bi-map me-2"></i>Wilayah Layanan
        </a>
        <a class="nav-link {{ request()->routeIs('technician.reviews.*') ? 'active' : '' }}" href="{{ route('technician.reviews.index') }}">
            <i class="bi bi-chat-square-quote me-2"></i>Ulasan Masuk
        </a>
        @if(auth()->user()->provider)
            <a class="nav-link" href="{{ route('providers.show', auth()->user()->provider->slug) }}" target="_blank">
                <i class="bi bi-box-arrow-up-right me-2"></i>Lihat Profil Publik
            </a>
        @endif
    </nav>
</div>
