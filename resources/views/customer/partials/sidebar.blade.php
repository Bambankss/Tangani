<div class="card card-tangani p-3">
    <div class="small text-muted fw-semibold px-2 mb-2">Menu Pelanggan</div>
    <nav class="nav flex-column panel-nav">
        <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i>Ringkasan
        </a>
        <a class="nav-link {{ request()->routeIs('customer.profile.*') ? 'active' : '' }}" href="{{ route('customer.profile.edit') }}">
            <i class="bi bi-person-gear me-2"></i>Edit Profil
        </a>
        <a class="nav-link {{ request()->routeIs('customer.reviews.*') ? 'active' : '' }}" href="{{ route('customer.reviews.index') }}">
            <i class="bi bi-star me-2"></i>Ulasan Saya
        </a>
        <a class="nav-link" href="{{ route('search.index') }}">
            <i class="bi bi-search me-2"></i>Cari Teknisi
        </a>
    </nav>
</div>
