@extends('layouts.app')

@section('title', 'Laporkan Ulasan — TANGANI')

@section('content')
<div class="container py-5" style="max-width: 680px;">
    <div class="card card-tangani p-4 p-md-5">
        <h1 class="h4 fw-bold mb-1"><i class="bi bi-flag text-danger me-2"></i>Laporkan Ulasan</h1>
        <p class="small text-muted mb-4">Laporan tidak otomatis menghapus ulasan. Admin akan meninjau berdasarkan aturan platform.</p>

        <div class="border rounded-3 p-3 bg-light mb-4">
            <div class="small text-muted mb-1">
                Ulasan untuk <strong>{{ $review->provider->business_name }}</strong> oleh <strong>{{ $review->user->name }}</strong>
            </div>
            <div class="mb-1">@include('partials.rating-stars', ['rating' => $review->rating])</div>
            <p class="small mb-0 text-secondary">{{ $review->comment }}</p>
        </div>

        <form method="POST" action="{{ route('reviews.report.store', $review) }}">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Alasan Pelaporan</label>
                <select name="reason_category" class="form-select" required>
                    <option value="">Pilih alasan...</option>
                    @foreach(config('tangani.report_reasons') as $key => $label)
                        <option value="{{ $key }}" @selected(old('reason_category') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold">Penjelasan Tambahan</label>
                <textarea name="reason_detail" rows="4" class="form-control" required placeholder="Jelaskan mengapa ulasan ini dianggap melanggar aturan platform (minimal 10 karakter)...">{{ old('reason_detail') }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-danger">Kirim Laporan</button>
                <a href="{{ url()->previous() }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
