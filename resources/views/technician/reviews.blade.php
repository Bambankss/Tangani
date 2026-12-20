@extends('layouts.app')

@section('title', 'Ulasan Masuk — TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('technician.partials.sidebar')
        </div>
        <div class="col-lg-9">
            <h1 class="h5 fw-bold mb-1">Ulasan yang Diterima</h1>
            <p class="small tgn-muted mb-4">Teknisi tidak dapat mengubah atau menghapus ulasan secara langsung, namun dapat melaporkan ulasan yang melanggar aturan.</p>

            @if($reviews->isEmpty())
                <div class="tgn-card p-5 text-center tgn-muted small">
                    Belum ada ulasan dari pelanggan.
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach($reviews as $review)
                        <div class="tgn-card p-4">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <div class="fw-semibold small">{{ $review->user->name }}</div>
                                    <div class="small">
                                        @include('partials.rating-stars', ['rating' => $review->rating])
                                        <span class="tgn-muted ms-1">{{ $review->created_at->translatedFormat('d M Y') }}</span>
                                    </div>
                                </div>
                                <span class="badge {{ $review->isVisible() ? 'badge-tgn-active' : 'badge-tgn-alert' }}">
                                    <i class="bi {{ $review->isVisible() ? 'bi-check-circle' : 'bi-eye-slash' }} me-1"></i>{{ $review->isVisible() ? 'Tampil Publik' : 'Disembunyikan Moderasi' }}
                                </span>
                            </div>
                            <p class="small mb-2">{{ $review->comment }}</p>

                            @if(! $review->isVisible() && $review->moderation_note)
                                <div class="tgn-disclaimer mb-2">
                                    <strong>Catatan Moderasi Admin:</strong> {{ $review->moderation_note }}
                                </div>
                            @endif

                            @if($review->isVisible())
                                @if(in_array($review->id, $pendingReportedIds, true))
                                    <span class="badge badge-tgn-draft"><i class="bi bi-clock me-1"></i>Laporan sedang ditinjau admin</span>
                                @else
                                    <a href="{{ route('reviews.report.create', $review) }}" class="btn btn-tgn-outline-dark btn-sm">
                                        <i class="bi bi-flag me-1"></i> Laporkan Ulasan
                                    </a>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="mt-3">{{ $reviews->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
