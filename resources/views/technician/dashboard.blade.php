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
                                'published' => 'badge-soft-success',
                                'suspended' => 'badge-soft-danger',
                                default => 'badge-soft-warning',
                            };
                            $statusLabel = match($provider->status) {
                                'published' => 'Dipublikasikan (Publik)',
                                'suspended' => 'Dinonaktifkan Admin',
                                default => 'Draft (Belum Publik)',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                        <span class="small text-muted">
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
                        <button type="submit" class="btn {{ $provider->isPublished() ? 'btn-outline-secondary' : 'btn-tangani' }} btn-sm">
                            <i class="bi {{ $provider->isPublished() ? 'bi-eye-slash' : 'bi-globe' }} me-1"></i>
                            {{ $provider->isPublished() ? 'Simpan sebagai Draft' : 'Publikasikan Profil' }}
                        </button>
                    </form>
                @endif
            </div>

            @if($provider->isSuspended())
                <div class="alert alert-danger border-0 shadow-sm mb-4">
                    <i class="bi bi-exclamation-octagon-fill me-2"></i>
                    Profil usaha Anda sedang dinonaktifkan (<code>suspended</code>) oleh admin sehingga tidak tampil di pencarian publik.
                </div>
            @elseif(! empty($missingForPublish))
                <div class="alert alert-warning border-0 shadow-sm mb-4 small">
                    <strong>Lengkapi sebelum publikasi:</strong> {{ implode(', ', $missingForPublish) }}.
                    <a href="{{ route('technician.profile.edit') }}" class="alert-link">Edit profil</a>
                </div>
            @endif

            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="small text-muted">Layanan Tersedia</div>
                        <div class="fs-3 fw-bold text-tangani">{{ $stats['available_services'] }}/{{ $stats['services'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="small text-muted">Kelurahan Layanan</div>
                        <div class="fs-3 fw-bold text-tangani">{{ $stats['areas'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="small text-muted">Rating Rata-rata</div>
                        <div class="fs-3 fw-bold text-tangani">{{ $provider->rating_count > 0 ? number_format($provider->rating_avg, 1) : '-' }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="small text-muted">Ulasan Disembunyikan</div>
                        <div class="fs-3 fw-bold text-muted">{{ $stats['hidden_reviews'] }}</div>
                    </div>
                </div>
            </div>

            <div class="card card-tangani p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Ulasan Terbaru yang Diterima</h2>
                    <a href="{{ route('technician.reviews.index') }}" class="small text-tangani text-decoration-none">Kelola & Laporkan</a>
                </div>
                @if($recentReviews->isEmpty())
                    <p class="small text-muted mb-0">Belum ada ulasan dari pelanggan.</p>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach($recentReviews as $review)
                            <div class="border-bottom pb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div>
                                        <span class="fw-semibold small">{{ $review->user->name }}</span>
                                        <span class="small ms-2">@include('partials.rating-stars', ['rating' => $review->rating])</span>
                                    </div>
                                    <span class="badge {{ $review->isVisible() ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                        {{ $review->isVisible() ? 'Tampil' : 'Disembunyikan' }}
                                    </span>
                                </div>
                                <p class="small text-secondary mb-0">{{ $review->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
