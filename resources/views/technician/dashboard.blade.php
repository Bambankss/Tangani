@extends('layouts.app')

@section('title', 'Dashboard Teknisi — TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('technician.partials.sidebar')
        </div>
        <div class="col-lg-9">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
                <div>
                    <h1 class="h4 fw-bold mb-1">{{ $provider->business_name }}</h1>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        @php
                            $badgeClass = match($provider->status) {
                                'published' => 'badge-tgn-active',
                                'suspended' => 'badge-tgn-alert',
                                default => 'badge-tgn-draft',
                            };
                            $badgeIcon = match($provider->status) {
                                'published' => 'bi-check-circle',
                                'suspended' => 'bi-slash-circle',
                                default => 'bi-file-earmark',
                            };
                            $statusLabel = match($provider->status) {
                                'published' => 'Dipublikasikan (Publik)',
                                'suspended' => 'Dinonaktifkan Admin',
                                default => 'Draft (Belum Publik)',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">
                            <i class="bi {{ $badgeIcon }} me-1"></i>{{ $statusLabel }}
                        </span>
                        <span class="small tgn-muted">
                            @if($provider->rating_count > 0)
                                ★ {{ number_format($provider->rating_avg, 1) }} ({{ $provider->rating_count }} ulasan tampil)
                            @else
                                Belum ada ulasan
                            @endif
                        </span>
                    </div>
                </div>
                @if(! $provider->isSuspended())
                    <form method="POST" action="{{ route('technician.profile.status') }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="{{ $provider->isPublished() ? 'draft' : 'published' }}">
                        <button type="submit" class="btn {{ $provider->isPublished() ? 'btn-tgn-outline-dark' : 'btn-tangani' }} btn-sm">
                            <i class="bi {{ $provider->isPublished() ? 'bi-eye-slash' : 'bi-globe' }} me-1"></i>
                            {{ $provider->isPublished() ? 'Simpan sebagai Draft' : 'Publikasikan Profil Sekarang' }}
                        </button>
                    </form>
                @endif
            </div>

            @include('technician.partials.stepper')

            @if($provider->isSuspended())
                <div class="alert tgn-alert-error mb-4 small">
                    <i class="bi bi-slash-circle-fill me-2" style="color: var(--tgn-aqua);"></i>
                    Profil usaha Anda sedang dinonaktifkan (<strong>suspended</strong>) oleh admin sehingga tidak tampil di pencarian publik.
                </div>
            @elseif(! empty($missingForPublish))
                <div class="tgn-alert-info p-3 mb-4 small">
                    <i class="bi bi-info-circle me-1"></i>
                    <strong>Lengkapi sebelum publikasi:</strong> {{ implode(', ', $missingForPublish) }}.
                    <a href="{{ route('technician.profile.edit') }}" class="fw-bold ms-1">Edit profil</a>
                </div>
            @elseif(! $provider->isPublished())
                <div class="tgn-alert-info p-3 mb-4 small d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                    <div>
                        <i class="bi bi-file-earmark me-1"></i>
                        <strong>Profil siap dipublikasikan!</strong> Seluruh data wajib telah lengkap.
                    </div>
                    <form method="POST" action="{{ route('technician.profile.status') }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="published">
                        <button type="submit" class="btn btn-tangani btn-sm">Publikasikan Sekarang</button>
                    </form>
                </div>
            @endif

            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="small tgn-muted">Layanan Tersedia</div>
                        <div class="fs-3 stat-value">{{ $stats['available_services'] }}/{{ $stats['services'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="small tgn-muted">Kelurahan Layanan</div>
                        <div class="fs-3 stat-value">{{ $stats['areas'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="small tgn-muted">Rating Rata-rata</div>
                        <div class="fs-3 stat-value">{{ $provider->rating_count > 0 ? number_format($provider->rating_avg, 1) : '-' }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="small tgn-muted">Ulasan Disembunyikan</div>
                        <div class="fs-3 stat-value tgn-muted">{{ $stats['hidden_reviews'] }}</div>
                    </div>
                </div>
            </div>

            <div class="tgn-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Ulasan Terbaru yang Diterima</h2>
                    <a href="{{ route('technician.reviews.index') }}" class="small fw-medium text-decoration-none">Kelola & Laporkan</a>
                </div>
                @if($recentReviews->isEmpty())
                    <p class="small tgn-muted mb-0">Belum ada ulasan dari pelanggan.</p>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach($recentReviews as $review)
                            <div class="border-bottom border-tgn pb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div>
                                        <span class="fw-semibold small">{{ $review->user->name }}</span>
                                        <span class="small ms-2">@include('partials.rating-stars', ['rating' => $review->rating])</span>
                                    </div>
                                    <span class="badge {{ $review->isVisible() ? 'badge-tgn-active' : 'badge-tgn-alert' }}">
                                        {{ $review->isVisible() ? 'Tampil' : 'Disembunyikan' }}
                                    </span>
                                </div>
                                <p class="small mb-0">{{ $review->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
