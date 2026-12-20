@extends('layouts.app')

@section('title', 'Moderasi Ulasan — Admin TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('admin.partials.sidebar')
        </div>
        <div class="col-lg-9">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h1 class="h5 fw-bold mb-0">Moderasi Ulasan</h1>
                <div class="btn-group btn-group-sm">
                    <a href="{{ route('admin.reviews.index') }}" class="btn {{ $status === '' ? 'btn-tangani' : 'btn-outline-tangani' }}">Semua</a>
                    <a href="{{ route('admin.reviews.index', ['status' => 'visible']) }}" class="btn {{ $status === 'visible' ? 'btn-tangani' : 'btn-outline-tangani' }}">Visible</a>
                    <a href="{{ route('admin.reviews.index', ['status' => 'hidden']) }}" class="btn {{ $status === 'hidden' ? 'btn-tangani' : 'btn-outline-tangani' }}">Hidden</a>
                </div>
            </div>

            <div class="alert alert-info small border-0 shadow-sm mb-3">
                <i class="bi bi-shield-check me-1"></i>
                <strong>Kebijakan Moderasi:</strong> Jangan menyembunyikan ulasan hanya karena rating rendah atau komentar negatif. Tindakan moderasi wajib berdasarkan pelanggaran aturan platform dengan catatan yang jelas.
            </div>

            <div class="d-flex flex-column gap-3">
                @foreach($reviews as $review)
                    <div class="card card-tangani p-4">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <div class="fw-bold small">{{ $review->provider?->business_name }} <span class="text-muted fw-normal">• oleh {{ $review->user?->name }}</span></div>
                                <div class="small">
                                    @include('partials.rating-stars', ['rating' => $review->rating])
                                    <span class="text-muted ms-1">{{ $review->created_at->translatedFormat('d M Y') }}</span>
                                    @if($review->reports_count > 0)
                                        <span class="badge badge-soft-warning ms-1">{{ $review->reports_count }} laporan</span>
                                    @endif
                                </div>
                            </div>
                            <span class="badge {{ $review->isVisible() ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                {{ $review->status }}
                            </span>
                        </div>
                        <p class="small text-secondary mb-3">{{ $review->comment }}</p>

                        @if($review->moderation_note)
                            <div class="small text-muted bg-light rounded p-2 mb-3">
                                <strong>Catatan terakhir:</strong> {{ $review->moderation_note }}
                                @if($review->moderator) — oleh {{ $review->moderator->name }}@endif
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.reviews.moderate', $review) }}" class="row g-2 align-items-end">
                            @csrf @method('PATCH')
                            <div class="col-md-3">
                                <select name="status" class="form-select form-select-sm" required>
                                    <option value="hidden" @selected($review->isVisible())>Sembunyikan (hidden)</option>
                                    <option value="visible" @selected(! $review->isVisible())>Tampilkan (visible)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="moderation_note" class="form-control form-control-sm" required placeholder="Alasan / catatan moderasi (wajib)...">
                            </div>
                            <div class="col-md-3 d-grid">
                                <button type="submit" class="btn btn-outline-tangani btn-sm">Terapkan</button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
            <div class="mt-3">{{ $reviews->links() }}</div>
        </div>
    </div>
</div>
@endsection
