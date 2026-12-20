@extends('layouts.app')

@section('title', 'Ulasan Saya — TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('customer.partials.sidebar')
        </div>
        <div class="col-lg-9">
            <h1 class="h5 fw-bold mb-3">Ulasan Saya</h1>

            @if($reviews->isEmpty())
                <div class="tgn-card p-5 text-center">
                    <i class="bi bi-star fs-1 tgn-text-deep mb-2 d-block"></i>
                    <p class="small tgn-muted mb-3">Anda belum pernah memberikan ulasan.</p>
                    <a href="{{ route('search.index') }}" class="btn btn-tangani btn-sm">Jelajahi Teknisi</a>
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach($reviews as $review)
                        <div class="tgn-card p-4">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <a href="{{ route('providers.show', $review->provider->slug) }}" class="fw-bold text-decoration-none" style="color: var(--tgn-abyss);">
                                        {{ $review->provider->business_name }}
                                    </a>
                                    <div class="small">
                                        @include('partials.rating-stars', ['rating' => $review->rating])
                                        <span class="tgn-muted ms-1">{{ $review->created_at->translatedFormat('d M Y') }}</span>
                                    </div>
                                </div>
                                <span class="badge {{ $review->isVisible() ? 'badge-tgn-active' : 'badge-tgn-alert' }}">
                                    <i class="bi {{ $review->isVisible() ? 'bi-check-circle' : 'bi-eye-slash' }} me-1"></i>{{ $review->isVisible() ? 'Tampil Publik' : 'Disembunyikan Admin' }}
                                </span>
                            </div>

                            <form method="POST" action="{{ route('reviews.update', $review) }}">
                                @csrf @method('PUT')
                                <div class="row g-2 mb-2">
                                    <div class="col-sm-4">
                                        <select name="rating" class="form-select form-select-sm" required>
                                            @for($r = 5; $r >= 1; $r--)
                                                <option value="{{ $r }}" @selected($review->rating === $r)>{{ $r }} Bintang</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <textarea name="comment" rows="2" class="form-control form-control-sm mb-2" required>{{ $review->comment }}</textarea>
                                @if(! $review->isVisible() && $review->moderation_note)
                                    <div class="tgn-disclaimer mb-2">
                                        <strong>Catatan Moderasi:</strong> {{ $review->moderation_note }}
                                    </div>
                                @endif
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-outline-tangani btn-sm">Simpan Edit</button>
                            </form>
                                    <form method="POST" action="{{ route('reviews.destroy', $review) }}" data-confirm="Apakah Anda yakin ingin menghapus ulasan ini?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-tgn-outline-dark btn-sm">Hapus</button>
                                    </form>
                                </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-3">{{ $reviews->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
