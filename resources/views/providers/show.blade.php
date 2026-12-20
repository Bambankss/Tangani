@extends('layouts.app')

@section('title', $provider->business_name . ' — TANGANI Kota Bengkulu')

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
            <li class="breadcrumb-item"><a href="{{ route('search.index') }}">Cari Teknisi</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $provider->business_name }}</li>
        </ol>
    </nav>

    @if(! $provider->isPubliclyVisible() && $canPreview)
        <div class="alert alert-warning d-flex align-items-center gap-2 border-0 shadow-sm mb-4">
            <i class="bi bi-eye-slash-fill"></i>
            <div>
                <strong>Mode Pratinjau:</strong> Profil ini berstatus <code>{{ $provider->status }}</code> dan saat ini tidak tampil pada pencarian publik.
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Profile Header -->
            <div class="card card-tangani p-4 mb-4">
                <div class="d-flex flex-column flex-sm-row align-items-sm-start gap-3">
                    @if($provider->photo_url)
                        <img src="{{ $provider->photo_url }}" alt="{{ $provider->business_name }}" class="provider-avatar provider-avatar-lg">
                    @else
                        <div class="provider-avatar provider-avatar-lg">{{ $initials }}</div>
                    @endif
                    <div class="flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <h1 class="h3 fw-bold mb-0">{{ $provider->business_name }}</h1>
                            @if($provider->rating_count === 0)
                                <span class="badge badge-soft-secondary">Teknisi Baru</span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                            @if($provider->rating_count > 0)
                                @include('partials.rating-stars', ['rating' => $provider->rating_avg])
                                <span class="fw-bold">{{ number_format($provider->rating_avg, 1) }}</span>
                                <span class="text-muted small">({{ $provider->rating_count }} ulasan)</span>
                            @else
                                <span class="small text-muted">Belum ada ulasan</span>
                            @endif
                        </div>
                        <p class="small text-muted mb-0">
                            <i class="bi bi-geo-alt-fill text-tangani me-1"></i>
                            {{ $provider->business_address }}@if($provider->village), Kel. {{ $provider->village->name }}, Kec. {{ $provider->village->district->name }}@endif
                        </p>
                    </div>
                </div>

                <hr class="my-4">
                <h2 class="h6 fw-bold mb-2">Tentang Usaha</h2>
                <p class="mb-0 text-secondary" style="white-space: pre-line;">{{ $provider->description }}</p>
            </div>

            <!-- Services -->
            <div class="card card-tangani p-4 mb-4">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-list-check text-tangani me-2"></i>Daftar Layanan & Estimasi Harga</h2>

                @if($provider->availableServices->isEmpty())
                    <p class="text-muted small mb-0">Belum ada layanan tersedia yang ditampilkan.</p>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach($provider->availableServices as $service)
                            <div class="border rounded-3 p-3 bg-light bg-opacity-50">
                                <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
                                    <div>
                                        <div class="badge badge-soft-primary mb-2">{{ $service->category?->display_name }}</div>
                                        <h3 class="h6 fw-bold mb-1">{{ $service->name }}</h3>
                                        @if($service->description)
                                            <p class="small text-muted mb-2">{{ $service->description }}</p>
                                        @endif
                                    </div>
                                    <div class="text-md-end flex-shrink-0">
                                        <div class="small text-muted">{{ $service->price_type_label }}</div>
                                        <div class="fw-bold text-tangani fs-6">{{ $service->formatted_price }}</div>
                                        <div class="small text-muted">{{ $service->price_unit }}</div>
                                    </div>
                                </div>
                                @if($service->images->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                        @foreach($service->images as $img)
                                            <a href="{{ $img->url }}" target="_blank" rel="noopener">
                                                <img src="{{ $img->url }}" alt="{{ $service->name }}" class="service-thumb">
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Service Areas -->
            <div class="card card-tangani p-4 mb-4">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-map text-tangani me-2"></i>Wilayah Layanan</h2>
                @if($groupedAreas->isEmpty())
                    <p class="text-muted small mb-0">Belum ada wilayah layanan yang ditentukan.</p>
                @else
                    <div class="row g-3">
                        @foreach($groupedAreas as $districtName => $villages)
                            <div class="col-md-6">
                                <div class="fw-semibold small text-tangani mb-1">Kec. {{ $districtName }}</div>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($villages as $village)
                                        <span class="badge badge-soft-secondary fw-normal">{{ $village->name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Reviews -->
            <div class="card card-tangani p-4" id="ulasan">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0">
                        <i class="bi bi-chat-square-quote text-tangani me-2"></i>Ulasan Pelanggan ({{ $provider->rating_count }})
                    </h2>
                </div>

                @auth
                    @if(auth()->user()->isCustomer() && $provider->isPubliclyVisible())
                        <div class="border rounded-3 p-3 bg-light mb-4">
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
                                <div class="small text-muted mb-3">
                                    <i class="bi bi-info-circle me-1"></i> Ulasan tidak diverifikasi terhadap transaksi dan harus sesuai ketentuan platform.
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="submit" class="btn btn-tangani btn-sm">
                                        {{ $userReview ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}
                                    </button>
                                </div>
                            </form>
                            @if($userReview)
                                <form method="POST" action="{{ route('reviews.destroy', $userReview) }}" class="mt-2" onsubmit="return confirm('Hapus ulasan Anda?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-link btn-sm text-danger p-0">Hapus ulasan saya</button>
                                </form>
                            @endif
                        </div>
                    @elseif(auth()->user()->isTechnician())
                        <div class="alert alert-light border small text-muted mb-4">
                            <i class="bi bi-info-circle me-1"></i> Akun teknisi tidak dapat menulis ulasan, namun dapat melaporkan ulasan yang melanggar aturan.
                        </div>
                    @endif
                @else
                    <div class="alert alert-light border small mb-4">
                        <a href="{{ route('login') }}" class="fw-semibold text-tangani">Masuk sebagai pelanggan</a> untuk memberikan rating dan ulasan.
                    </div>
                @endauth

                @if($reviews->isEmpty())
                    <p class="text-muted small mb-0">Belum ada ulasan publik untuk teknisi ini.</p>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach($reviews as $review)
                            <div class="border-bottom pb-3">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <div>
                                        <span class="fw-semibold small">{{ $review->user->name }}</span>
                                        <div class="small">
                                            @include('partials.rating-stars', ['rating' => $review->rating])
                                            <span class="text-muted ms-1">{{ $review->created_at->translatedFormat('d M Y') }}</span>
                                        </div>
                                    </div>
                                    @auth
                                        @can('report', $review)
                                            @if(in_array($review->id, $reportedReviewIds, true))
                                                <span class="badge badge-soft-warning">Sudah Dilaporkan</span>
                                            @else
                                                <a href="{{ route('reviews.report.create', $review) }}" class="btn btn-link btn-sm text-muted text-decoration-none p-0">
                                                    <i class="bi bi-flag me-1"></i>Laporkan
                                                </a>
                                            @endif
                                        @endcan
                                    @endauth
                                </div>
                                <p class="small mb-0 text-secondary" style="white-space: pre-line;">{{ $review->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3">{{ $reviews->links() }}</div>
                @endif
            </div>
        </div>

        <!-- Sidebar Contact -->
        <div class="col-lg-4">
            <div class="card card-tangani p-4 sticky-lg-top" style="top: 84px;">
                <h2 class="h6 fw-bold mb-3">Hubungi Teknisi Secara Langsung</h2>
                <div class="d-flex flex-column gap-2 mb-3">
                    @if($provider->whatsapp_url)
                        <a href="{{ $provider->whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-whatsapp py-2">
                            <i class="bi bi-whatsapp me-2"></i>Chat via WhatsApp
                        </a>
                    @endif
                    @if($provider->contact_phone)
                        <a href="tel:{{ preg_replace('/\D+/', '', $provider->contact_phone) }}" class="btn btn-outline-tangani py-2">
                            <i class="bi bi-telephone me-2"></i>{{ $provider->contact_phone }}
                        </a>
                    @endif
                </div>

                @if($provider->operating_hours)
                    <div class="small mb-3">
                        <div class="text-muted fw-semibold mb-1"><i class="bi bi-clock me-1"></i> Jam Operasional</div>
                        <div>{{ $provider->operating_hours }}</div>
                    </div>
                @endif

                <div class="disclaimer-box p-3">
                    <div class="fw-semibold mb-1"><i class="bi bi-shield-exclamation me-1"></i> Catatan Penting</div>
                    <p class="mb-0">
                        Profil dipublikasikan mandiri tanpa verifikasi profesional dari TANGANI. Harga bersifat estimasi awal; negosiasi, pembayaran, dan pengerjaan berlangsung di luar platform.
                    </p>
                </div>
            </div>
        </div>
    </div>

    @if($similarProviders->isNotEmpty())
        <section class="mt-5">
            <h2 class="h5 fw-bold mb-3"><i class="bi bi-stars text-tangani me-2"></i>Teknisi Serupa</h2>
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
@endsection
