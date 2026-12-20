<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TANGANI — Temukan Layanan, Dapatkan Solusi')</title>
    <meta name="description" content="@yield('meta_description', 'Platform pencarian dan rekomendasi teknisi lokal Kota Bengkulu berdasarkan kategori, wilayah layanan, harga, dan ulasan pelanggan.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/tangani.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="@yield('body_class')">
    <nav class="navbar navbar-expand-lg navbar-tangani sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('home') }}">
                <span class="brand-mark"><i class="bi bi-wrench-adjustable"></i></span>
                <span>
                    <span class="d-block lh-1" style="letter-spacing: 0.02em; font-weight: 800;">TANGANI<span class="brand-dot">.</span></span>
                    <small class="d-block fw-medium" style="font-size: 0.68rem; color: var(--tgn-mint);">Kota Bengkulu</small>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="Buka navigasi">
                <i class="bi bi-list fs-4"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('search.*') ? 'active' : '' }}" href="{{ route('search.index') }}">Jelajahi Teknisi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori Layanan</a>
                    </li>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-ice btn-sm px-3">Masuk</a>
                        <div class="dropdown">
                            <button class="btn btn-tgn-accent btn-sm px-3 dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                                Daftar
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('register.technician') }}">
                                        <i class="bi bi-tools me-2 tgn-text-deep"></i>Daftar sebagai Teknisi
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('register.customer') }}">
                                        <i class="bi bi-person me-2 tgn-text-deep"></i>Daftar sebagai Pelanggan
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @else
                        @if(auth()->user()->isTechnician())
                            <a href="{{ route('technician.dashboard') }}" class="btn btn-outline-ice btn-sm d-flex align-items-center gap-2">
                                <i class="bi bi-speedometer2"></i>
                                <span>Dashboard Teknisi</span>
                                @if($navProviderStatus)
                                    <span class="badge-tgn-nav-count text-capitalize">{{ $navProviderStatus }}</span>
                                @endif
                            </a>
                        @elseif(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-ice btn-sm d-flex align-items-center gap-2">
                                <i class="bi bi-shield-check"></i>
                                <span>Panel Admin</span>
                                @if($navPendingReports > 0)
                                    <span class="badge-tgn-nav-count" title="{{ $navPendingReports }} laporan menunggu">{{ $navPendingReports }}</span>
                                @endif
                            </a>
                        @endif

                        <div class="dropdown">
                            <button class="btn btn-tgn-accent btn-sm dropdown-toggle d-flex align-items-center gap-2 px-3" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i>
                                <span class="text-truncate" style="max-width: 140px;">{{ auth()->user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(auth()->user()->isCustomer())
                                    <li><a class="dropdown-item py-2" href="{{ route('customer.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('customer.profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Profil Saya</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('customer.reviews.index') }}"><i class="bi bi-star me-2"></i>Ulasan Saya</a></li>
                                @elseif(auth()->user()->isTechnician())
                                    <li><a class="dropdown-item py-2" href="{{ route('technician.profile.edit') }}"><i class="bi bi-shop me-2"></i>Profil Usaha</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('technician.services.index') }}"><i class="bi bi-list-check me-2"></i>Layanan & Harga</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('technician.areas.edit') }}"><i class="bi bi-map me-2"></i>Wilayah Layanan</a></li>
                                @elseif(auth()->user()->isAdmin())
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.reports.index') }}"><i class="bi bi-flag me-2"></i>Laporan Ulasan @if($navPendingReports > 0)({{ $navPendingReports }})@endif</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.categories.index') }}"><i class="bi bi-tags me-2"></i>Kategori</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.users.index') }}"><i class="bi bi-people me-2"></i>Pengguna</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 fw-semibold">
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
                        <span class="fs-5 fw-bold" style="color: var(--tgn-ice); font-family: 'Plus Jakarta Sans', sans-serif;">TANGANI<span class="brand-dot">.</span></span>
                    </div>
                    <p class="small mb-3">
                        Temukan Layanan, Dapatkan Solusi. Platform direktori pencarian dan rekomendasi teknisi lokal di Kota Bengkulu.
                    </p>
                    <div class="footer-disclaimer">
                        <i class="bi bi-info-circle me-1" style="color: var(--tgn-aqua);"></i>
                        TANGANI tidak menangani pemesanan, pembayaran, maupun pelaksanaan pekerjaan. Profil dan harga bersifat informasi awal yang dipublikasikan mandiri oleh penyedia jasa.
                    </div>
                </div>
                <div class="col-6 col-lg-3 offset-lg-1">
                    <h6 class="fw-bold mb-3">Jelajahi</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('categories.index') }}">Kategori Layanan</a></li>
                        <li><a href="{{ route('search.index') }}">Jelajahi Teknisi</a></li>
                        <li><a href="{{ route('register.technician') }}">Daftarkan Usaha Teknisi</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="fw-bold mb-3">Informasi</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('legal.terms') }}">Ketentuan Layanan</a></li>
                        <li><a href="{{ route('legal.privacy') }}">Kebijakan Privasi</a></li>
                        <li><i class="bi bi-geo-alt me-1" style="color: var(--tgn-aqua);"></i>Kota Bengkulu, Indonesia</li>
                    </ul>
                </div>
            </div>
            <hr class="footer-divider my-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between small gap-2">
                <span>&copy; {{ date('Y') }} TANGANI — Kota Bengkulu.</span>
                <span>Platform Pencarian & Rekomendasi Teknisi Lokal</span>
            </div>
        </div>
    </footer>

    <!-- Reusable Confirmation Modal (NFR-07) -->
    <div class="modal fade" id="tgnConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header py-3">
                    <h5 class="modal-title h6 fw-bold mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Aksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small" id="tgnConfirmMessage">
                    Apakah Anda yakin ingin melanjutkan tindakan ini?
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-tgn-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-tgn-dark btn-sm" id="tgnConfirmSubmit">Ya, Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const modalEl = document.getElementById('tgnConfirmModal');
        const msgEl = document.getElementById('tgnConfirmMessage');
        const submitBtn = document.getElementById('tgnConfirmSubmit');
        let pendingForm = null;

        if (modalEl && submitBtn) {
            const modal = new bootstrap.Modal(modalEl);
            document.addEventListener('submit', (e) => {
                const form = e.target;
                if (form.dataset.confirm && form.dataset.confirmed !== 'true') {
                    e.preventDefault();
                    pendingForm = form;
                    msgEl.textContent = form.dataset.confirm;
                    modal.show();
                }
            });

            submitBtn.addEventListener('click', () => {
                if (pendingForm) {
                    pendingForm.dataset.confirmed = 'true';
                    modal.hide();
                    pendingForm.submit();
                    pendingForm = null;
                }
            });
        }
    });
    </script>
    @stack('scripts')
</body>
</html>
