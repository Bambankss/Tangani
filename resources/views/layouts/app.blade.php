<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TANGANI — Temukan Layanan, Dapatkan Solusi')</title>
    <meta name="description" content="@yield('meta_description', 'Platform pencarian dan rekomendasi teknisi lokal Kota Bengkulu berdasarkan kategori, wilayah layanan, harga, dan ulasan pelanggan.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/tangani.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-tangani sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-tangani" href="{{ route('home') }}">
                <span class="brand-mark"><i class="bi bi-wrench-adjustable"></i></span>
                <span>
                    <span class="d-block lh-1" style="letter-spacing: 0.02em;">TANGANI</span>
                    <small class="fw-medium text-muted d-block" style="font-size: 0.68rem;">Kota Bengkulu</small>
                </span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'fw-semibold text-tangani' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'fw-semibold text-tangani' : '' }}" href="{{ route('categories.index') }}">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('search.*') ? 'fw-semibold text-tangani' : '' }}" href="{{ route('search.index') }}">Cari Teknisi</a>
                    </li>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-tangani btn-sm px-3">Masuk</a>
                        <div class="dropdown">
                            <button class="btn btn-tangani btn-sm px-3 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                Daftar
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('register.customer') }}">
                                        <i class="bi bi-person me-2 text-tangani"></i>Sebagai Pelanggan
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('register.technician') }}">
                                        <i class="bi bi-tools me-2 text-tangani"></i>Sebagai Teknisi / Usaha
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @else
                        @php
                            $dashboardRoute = match(auth()->user()->role) {
                                'admin' => route('admin.dashboard'),
                                'technician' => route('technician.dashboard'),
                                default => route('customer.dashboard'),
                            };
                            $roleLabel = match(auth()->user()->role) {
                                'admin' => 'Admin',
                                'technician' => 'Teknisi',
                                default => 'Pelanggan',
                            };
                        @endphp
                        <div class="dropdown">
                            <button class="btn btn-light border btn-sm dropdown-toggle d-flex align-items-center gap-2 px-3" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle text-tangani"></i>
                                <span class="text-truncate" style="max-width: 140px;">{{ auth()->user()->name }}</span>
                                <span class="badge badge-soft-primary">{{ $roleLabel }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                <li><a class="dropdown-item py-2" href="{{ $dashboardRoute }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                @if(auth()->user()->isTechnician())
                                    <li><a class="dropdown-item py-2" href="{{ route('technician.services.index') }}"><i class="bi bi-list-check me-2"></i>Layanan Saya</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('technician.profile.edit') }}"><i class="bi bi-shop me-2"></i>Profil Usaha</a></li>
                                @elseif(auth()->user()->isCustomer())
                                    <li><a class="dropdown-item py-2" href="{{ route('customer.reviews.index') }}"><i class="bi bi-star me-2"></i>Ulasan Saya</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('customer.profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Profil Saya</a></li>
                                @elseif(auth()->user()->isAdmin())
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.reports.index') }}"><i class="bi bi-flag me-2"></i>Laporan Ulasan</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.categories.index') }}"><i class="bi bi-tags me-2"></i>Kategori</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main>
        @include('partials.flash')
        @yield('content')
    </main>

    <footer class="footer-tangani py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-mark"><i class="bi bi-wrench-adjustable"></i></span>
                        <span class="fs-5 fw-bold text-white">TANGANI</span>
                    </div>
                    <p class="small mb-2 text-secondary-emphasis" style="color: #94a3b8 !important;">
                        Temukan Layanan, Dapatkan Solusi. Platform direktori pencarian dan rekomendasi teknisi lokal di Kota Bengkulu.
                    </p>
                    <p class="small mb-0" style="color: #94a3b8;">
                        <i class="bi bi-info-circle me-1"></i>
                        TANGANI tidak menangani pemesanan, pembayaran, maupun pelaksanaan pekerjaan. Profil dan harga bersifat informasi awal yang diberikan penyedia jasa secara mandiri.
                    </p>
                </div>
                <div class="col-6 col-lg-3 offset-lg-1">
                    <h6 class="text-white fw-semibold mb-3">Jelajahi</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('categories.index') }}">Kategori Layanan</a></li>
                        <li><a href="{{ route('search.index') }}">Cari Teknisi</a></li>
                        <li><a href="{{ route('register.technician') }}">Daftarkan Usaha Teknisi</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-semibold mb-3">Informasi</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('legal.terms') }}">Ketentuan Layanan</a></li>
                        <li><a href="{{ route('legal.privacy') }}">Kebijakan Privasi</a></li>
                        <li class="text-secondary"><i class="bi bi-geo-alt me-1"></i>Kota Bengkulu, Indonesia</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between small" style="color: #94a3b8;">
                <span>&copy; {{ date('Y') }} TANGANI — Kota Bengkulu.</span>
                <span>Platform Pencarian & Rekomendasi Teknisi Lokal</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
