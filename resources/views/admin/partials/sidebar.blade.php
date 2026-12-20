<div class="card card-tangani p-3">
    <div class="small text-muted fw-semibold px-2 mb-2">Panel Admin</div>
    <nav class="nav flex-column panel-nav">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i>Ringkasan
        </a>
        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
            <i class="bi bi-people me-2"></i>Pengguna
        </a>
        <a class="nav-link {{ request()->routeIs('admin.providers.*') ? 'active' : '' }}" href="{{ route('admin.providers.index') }}">
            <i class="bi bi-shop me-2"></i>Profil Teknisi
        </a>
        <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
            <i class="bi bi-tags me-2"></i>Kategori Layanan
        </a>
        <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">
            <i class="bi bi-chat-square-quote me-2"></i>Moderasi Ulasan
        </a>
        <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
            <i class="bi bi-flag me-2"></i>Laporan Ulasan
        </a>
    </nav>
</div>
