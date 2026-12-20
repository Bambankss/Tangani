@extends('layouts.app')

@section('title', $provider->business_name . ' — TANGANI Kota Bengkulu')
@section('body_class', 'has-sticky-bar')

@section('content')
@php
    $initials = collect(explode(' ', trim($provider->business_name)))
        ->filter()->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');
@endphp
<div class="container py-4 py-md-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('search.index') }}">Jelajahi Teknisi</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $provider->business_name }}</li>
        </ol>
    </nav>

    @if(! $provider->isPubliclyVisible() && $canPreview)
        <div class="alert tgn-alert-error d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-eye-slash-fill" style="color: var(--tgn-aqua);"></i>
            <div class="small">
                <strong>Mode Pratinjau:</strong> Profil ini berstatus <strong>{{ $provider->status }}</strong> dan saat ini tidak tampil pada pencarian publik.
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Profile Header -->
            <div class="tgn-card p-4 mb-3">
                <div class="d-flex flex-column flex-sm-row align-items-sm-start gap-3">
                    @if($provider->photo_url)
                        <img src="{{ $provider->photo_url }}" alt="{{ $provider->business_name }}" class="provider-avatar provider-avatar-lg">
                    @else
                        <div class="provider-avatar provider-avatar-lg">{{ $initials }}</div>
                    @endif
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <h1 class="h3 fw-bold mb-0">{{ $provider->business_name }}</h1>
                            @if($provider->rating_count === 0)
                                <span class="badge badge-tgn-draft rounded-pill px-2 py-1">Teknisi Baru</span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                            @if($provider->rating_count > 0)
                                @include('partials.rating-stars', ['rating' => $provider->rating_avg])
                                <span class="fw-bold">{{ number_format($provider->rating_avg, 1) }}</span>
                                <span class="tgn-muted small">({{ $provider->rating_count }} ulasan)</span>
                            @else
                                <span class="small tgn-muted">Belum ada ulasan</span>
                            @endif
                        </div>
                        <p class="small tgn-muted mb-1">
                            <i class="bi bi-geo-alt-fill tgn-text-deep me-1"></i>
                            {{ $provider->business_address }}@if($provider->village), Kel. {{ $provider->village->name }}, Kec. {{ $provider->village->district->name }}@endif
                        </p>
                        @if($provider->operating_hours)
                            <p class="small tgn-muted mb-0">
                                <i class="bi bi-clock tgn-text-deep me-1"></i>{{ $provider->operating_hours }}
                            </p>
                        @endif
                    </div>
                </div>

                <hr class="border-tgn my-3">
                <h2 class="h6 fw-bold mb-2">Tentang Usaha</h2>
                <p class="mb-0 small" style="white-space: pre-line;">{{ $provider->description }}</p>
            </div>

            <!-- Sticky Section Navigation Tabs -->
            <nav class="detail-tabs sticky-top mb-4" style="top: 76px; z-index: 9;" aria-label="Navigasi profil teknisi">
                <a href="#layanan" class="detail-tab-link active">
                    <i class="bi bi-list-check me-1"></i>Layanan ({{ $provider->availableServices->count() }})
                </a>
                <a href="#wilayah" class="detail-tab-link">
                    <i class="bi bi-map me-1"></i>Wilayah ({{ $provider->serviceAreas->count() }})
                </a>
                <a href="#ulasan" class="detail-tab-link">
                    <i class="bi bi-chat-square-quote me-1"></i>Ulasan ({{ $provider->rating_count }})
                </a>
                @if($similarProviders->isNotEmpty())
                    <a href="#serupa" class="detail-tab-link">
                        <i class="bi bi-stars me-1"></i>Serupa
                    </a>
                @endif
            </nav>

            <!-- Services & Prices -->
            <div class="tgn-card p-4 mb-4 detail-section" id="layanan">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-list-check tgn-text-deep me-2"></i>Daftar Layanan & Estimasi Harga</h2>

                @if($provider->availableServices->isEmpty())
                    <p class="tgn-muted small mb-0">Belum ada layanan tersedia yang ditampilkan.</p>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach($provider->availableServices as $service)
                            <div class="tgn-inner-box p-3">
                                <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
                                    <div>
                                        <span class="tgn-chip mb-2" style="font-size: 0.72rem; padding: 0.16rem 0.55rem;">
                                            {{ $service->category?->display_name }}
                                        </span>
                                        <h3 class="h6 fw-bold mb-1">{{ $service->name }}</h3>
                                        @if($service->description)
                                            <p class="small tgn-muted mb-2">{{ $service->description }}</p>
                                        @endif
                                    </div>
                                    <div class="text-md-end flex-shrink-0">
                                        <div class="small tgn-muted">{{ $service->price_type_label }}</div>
                                        <div class="tgn-price fs-6">{{ $service->formatted_price }}</div>
                                        <div class="small tgn-muted">{{ $service->price_unit }}</div>
                                    </div>
                                </div>
                                @if($service->images->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                        @foreach($service->images as $img)
                                            <img src="{{ $img->url }}"
                                                 alt="{{ $service->name }}"
                                                 class="service-thumb js-lightbox-trigger"
                                                 data-src="{{ $img->url }}"
                                                 data-caption="{{ $service->name }}">
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Service Areas -->
            <div class="tgn-card p-4 mb-4 detail-section" id="wilayah">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-map tgn-text-deep me-2"></i>Wilayah Layanan</h2>
                @if($groupedAreas->isEmpty())
                    <p class="tgn-muted small mb-0">Belum ada wilayah layanan yang ditentukan.</p>
                @else
                    <div class="row g-3">
                        @foreach($groupedAreas as $districtName => $villages)
                            <div class="col-md-6">
                                <div class="tgn-inner-box p-3 h-100">
                                    <div class="fw-bold small tgn-text-deep mb-2">Kec. {{ $districtName }}</div>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($villages as $village)
                                            <span class="tgn-chip" style="font-size: 0.74rem; padding: 0.18rem 0.55rem;">{{ $village->name }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Reviews + Rating Distribution Summary -->
            <div class="tgn-card p-4 detail-section" id="ulasan">
                <h2 class="h5 fw-bold mb-3">
                    <i class="bi bi-chat-square-quote tgn-text-deep me-2"></i>Ulasan Pelanggan ({{ $provider->rating_count }})
                </h2>

                @if($provider->rating_count > 0)
                    <div class="tgn-inner-box p-3 mb-4">
                        <div class="row g-3 align-items-center">
                            <div class="col-sm-4 text-center border-sm-end border-tgn">
                                <div class="display-6 fw-bold stat-value lh-1 mb-1">{{ number_format($provider->rating_avg, 1) }}</div>
                                <div class="mb-1">@include('partials.rating-stars', ['rating' => $provider->rating_avg])</div>
                                <div class="small tgn-muted">{{ $provider->rating_count }} ulasan tampil</div>
                            </div>
                            <div class="col-sm-8">
                                @foreach($ratingDistribution as $star => $count)
                                    @php
                                        $pct = $provider->rating_count > 0 ? round(($count / $provider->rating_count) * 100) : 0;
                                    @endphp
                                    <div class="d-flex align-items-center gap-2 mb-1 small">
                                        <span class="fw-semibold" style="width: 34px; font-variant-numeric: tabular-nums;">{{ $star }} ★</span>
                                        <div class="rating-bar-track">
                                            <div class="rating-bar-fill" style="width: {{ $pct }}%;"></div>
                                        </div>
                                        <span class="tgn-muted text-end" style="width: 28px; font-variant-numeric: tabular-nums;">{{ $count }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                @auth
                    @if(auth()->user()->isCustomer() && $provider->isPubliclyVisible())
                        <div class="tgn-inner-box p-3 mb-4">
                            <h3 class="h6 fw-bold mb-2">
                                {{ $userReview ? 'Edit Ulasan Anda' : 'Tulis Ulasan untuk Teknisi Ini' }}
                            </h3>
                            <form method="POST" action="{{ $userReview ? route('reviews.update', $userReview) : route('reviews.store', $provider) }}">
                                @csrf
                                @if($userReview) @method('PUT') @endif
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Rating (1–5)</label>
                                    <select name="rating" class="form-select form-select-sm" style="max-width: 220px;" required>
                                        <option value="">Pilih rating...</option>
                                        @for($r = 5; $r >= 1; $r--)
                                            <option value="{{ $r }}" @selected((int) old('rating', $userReview?->rating) === $r)>
                                                {{ $r }} Bintang
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Komentar</label>
                                    <textarea name="comment" rows="3" class="form-control form-control-sm" required placeholder="Ceritakan pengalaman Anda...">{{ old('comment', $userReview?->comment) }}</textarea>
                                </div>
                                <div class="tgn-disclaimer mb-3">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Ulasan tidak diverifikasi terhadap bukti transaksi dan wajib sesuai ketentuan platform.
                                </div>
                                <button type="submit" class="btn btn-tangani btn-sm">
                                    {{ $userReview ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}
                                </button>
                            </form>
                            @if($userReview)
                                <form method="POST" action="{{ route('reviews.destroy', $userReview) }}" class="mt-2" data-confirm="Apakah Anda yakin ingin menghapus ulasan Anda?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-link btn-sm p-0 fw-semibold" style="color: var(--tgn-abyss);">
                                        <i class="bi bi-trash me-1"></i>Hapus ulasan saya
                                    </button>
                                </form>
                            @endif
                        </div>
                    @elseif(auth()->user()->isTechnician())
                        <div class="tgn-alert-info p-3 small mb-4">
                            <i class="bi bi-info-circle me-1"></i> Akun teknisi tidak dapat menulis ulasan, namun dapat melaporkan ulasan yang melanggar aturan.
                        </div>
                    @endif
                @else
                    <div class="tgn-alert-info p-3 small mb-4">
                        <a href="{{ route('login') }}" class="fw-bold">Masuk sebagai pelanggan</a> untuk memberikan rating dan ulasan.
                    </div>
                @endauth

                @if($reviews->isEmpty())
                    <p class="tgn-muted small mb-0">Belum ada ulasan publik untuk teknisi ini.</p>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach($reviews as $review)
                            <div class="border-bottom border-tgn pb-3">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <div>
                                        <span class="fw-semibold small">{{ $review->user->name }}</span>
                                        <div class="small">
                                            @include('partials.rating-stars', ['rating' => $review->rating])
                                            <span class="tgn-muted ms-1">{{ $review->created_at->translatedFormat('d M Y') }}</span>
                                        </div>
                                    </div>
                                    @auth
                                        @can('report', $review)
                                            @if(in_array($review->id, $reportedReviewIds, true))
                                                <span class="badge badge-tgn-draft"><i class="bi bi-clock me-1"></i>Sudah Dilaporkan</span>
                                            @else
                                                <button type="button"
                                                        class="btn btn-link btn-sm text-decoration-none p-0 fw-medium js-report-btn"
                                                        style="color: var(--tgn-deep);"
                                                        data-action="{{ route('reviews.report.store', $review) }}"
                                                        data-author="{{ $review->user->name }}"
                                                        data-excerpt="{{ Str::limit($review->comment, 140) }}">
                                                    <i class="bi bi-flag me-1"></i>Laporkan
                                                </button>
                                            @endif
                                        @endcan
                                    @endauth
                                </div>
                                <p class="small mb-0" style="white-space: pre-line;">{{ $review->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3">{{ $reviews->links() }}</div>
                @endif
            </div>
        </div>

        <!-- Desktop Sticky Contact Sidebar -->
        <div class="col-lg-4">
            <div class="tgn-card p-4 sticky-lg-top" style="top: 86px;">
                <h2 class="h6 fw-bold mb-1">Hubungi Teknisi Langsung</h2>
                <p class="small tgn-muted mb-3">Diskusikan kebutuhan, estimasi akhir, dan jadwal pengerjaan langsung.</p>
                <div class="d-flex flex-column gap-2 mb-3">
                    @if($provider->whatsapp_url)
                        <a href="{{ $provider->whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-whatsapp py-2">
                            <i class="bi bi-whatsapp me-2"></i>Hubungi via WhatsApp
                        </a>
                    @endif
                    @if($provider->contact_phone)
                        <a href="tel:{{ preg_replace('/\D+/', '', $provider->contact_phone) }}" class="btn btn-outline-tangani py-2">
                            <i class="bi bi-telephone me-2"></i>{{ $provider->contact_phone }}
                        </a>
                    @endif
                </div>

                @if($provider->operating_hours)
                    <div class="tgn-inner-box p-2 px-3 small mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-clock tgn-text-deep"></i>
                        <span>{{ $provider->operating_hours }}</span>
                    </div>
                @endif

                <div class="tgn-disclaimer">
                    <div class="fw-bold mb-1"><i class="bi bi-info-circle me-1"></i> Catatan Penting</div>
                    <p class="mb-0">
                        Profil dipublikasikan mandiri tanpa verifikasi profesional dari TANGANI. Harga bersifat estimasi awal; negosiasi, pembayaran, dan pengerjaan berlangsung di luar platform.
                    </p>
                </div>
            </div>
        </div>
    </div>

    @if($similarProviders->isNotEmpty())
        <section class="mt-5 detail-section" id="serupa">
            <h2 class="h5 fw-bold mb-3"><i class="bi bi-stars tgn-text-deep me-2"></i>Teknisi Serupa</h2>
            <div class="row g-3">
                @foreach($similarProviders as $sim)
                    <div class="col-md-6 col-lg-4">
                        @include('partials.provider-card', ['provider' => $sim, 'score' => $sim->recommendation_score])
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>

<!-- Mobile Sticky Bottom Contact Bar -->
@if($provider->whatsapp_url || $provider->contact_phone)
<div class="sticky-contact-bar d-md-none">
    <div class="d-flex gap-2">
        @if($provider->whatsapp_url)
            <a href="{{ $provider->whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-whatsapp flex-grow-1">
                <i class="bi bi-whatsapp me-1"></i> WhatsApp
            </a>
        @endif
        @if($provider->contact_phone)
            <a href="tel:{{ preg_replace('/\D+/', '', $provider->contact_phone) }}" class="btn btn-outline-tangani flex-grow-1">
                <i class="bi bi-telephone me-1"></i> Telepon
            </a>
        @endif
    </div>
</div>
@endif

<!-- Gallery Lightbox Modal -->
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h5 class="modal-title h6 fw-bold mb-0" id="lightboxCaption">Gambar Layanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center p-2">
                <img id="lightboxImage" src="" alt="" class="img-fluid rounded-3" style="max-height: 75vh;">
            </div>
        </div>
    </div>
</div>

<!-- Review Report Modal -->
@auth
<div class="modal fade" id="reportReviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="reportReviewForm" action="">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title h6 fw-bold mb-0"><i class="bi bi-flag me-2"></i>Laporkan Ulasan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="tgn-inner-box p-2 px-3 small mb-3">
                        <div class="fw-semibold" id="reportAuthor"></div>
                        <div class="tgn-muted" id="reportExcerpt"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alasan Pelaporan</label>
                        <select name="reason_category" class="form-select form-select-sm" required>
                            <option value="">Pilih alasan...</option>
                            @foreach(config('tangani.report_reasons') as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Penjelasan Tambahan</label>
                        <textarea name="reason_detail" rows="3" class="form-control form-control-sm" required minlength="10" placeholder="Jelaskan alasan pelaporan minimal 10 karakter..."></textarea>
                    </div>
                    <div class="form-text">Laporan tidak otomatis menghapus ulasan; admin akan meninjau berdasarkan aturan platform.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-tgn-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-tgn-dark btn-sm">Kirim Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endauth
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Active tab sync on click & scroll
    const tabLinks = document.querySelectorAll('.detail-tab-link');
    tabLinks.forEach(link => {
        link.addEventListener('click', () => {
            tabLinks.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
        });
    });

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = '#' + entry.target.id;
                    tabLinks.forEach(l => l.classList.toggle('active', l.getAttribute('href') === id));
                }
            });
        }, { rootMargin: '-25% 0px -60% 0px' });

        document.querySelectorAll('.detail-section').forEach(sec => observer.observe(sec));
    }

    // Lightbox modal
    const lbEl = document.getElementById('lightboxModal');
    if (lbEl) {
        const lbModal = new bootstrap.Modal(lbEl);
        const lbImg = document.getElementById('lightboxImage');
        const lbCaption = document.getElementById('lightboxCaption');
        document.querySelectorAll('.js-lightbox-trigger').forEach(el => {
            el.addEventListener('click', () => {
                lbImg.src = el.dataset.src;
                lbCaption.textContent = el.dataset.caption || 'Gambar Layanan';
                lbModal.show();
            });
        });
    }

    // Quick report modal
    const repEl = document.getElementById('reportReviewModal');
    if (repEl) {
        const repModal = new bootstrap.Modal(repEl);
        const repForm = document.getElementById('reportReviewForm');
        const repAuthor = document.getElementById('reportAuthor');
        const repExcerpt = document.getElementById('reportExcerpt');
        document.querySelectorAll('.js-report-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                repForm.action = btn.dataset.action;
                repAuthor.textContent = 'Oleh: ' + btn.dataset.author;
                repExcerpt.textContent = btn.dataset.excerpt;
                repModal.show();
            });
        });
    }
});
</script>
@endpush
