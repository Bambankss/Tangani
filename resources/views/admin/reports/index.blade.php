@extends('layouts.app')

@section('title', 'Laporan Ulasan — Admin TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('admin.partials.sidebar')
        </div>
        <div class="col-lg-9">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h1 class="h5 fw-bold mb-0">Pengelolaan Laporan Ulasan</h1>
                <div class="btn-group btn-group-sm">
                    <a href="{{ route('admin.reports.index') }}" class="btn {{ $status === '' ? 'btn-tangani' : 'btn-outline-tangani' }}">Semua</a>
                    <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}" class="btn {{ $status === 'pending' ? 'btn-tangani' : 'btn-outline-tangani' }}">Pending</a>
                    <a href="{{ route('admin.reports.index', ['status' => 'reviewed']) }}" class="btn {{ $status === 'reviewed' ? 'btn-tangani' : 'btn-outline-tangani' }}">Reviewed</a>
                    <a href="{{ route('admin.reports.index', ['status' => 'resolved']) }}" class="btn {{ $status === 'resolved' ? 'btn-tangani' : 'btn-outline-tangani' }}">Resolved</a>
                    <a href="{{ route('admin.reports.index', ['status' => 'rejected']) }}" class="btn {{ $status === 'rejected' ? 'btn-tangani' : 'btn-outline-tangani' }}">Rejected</a>
                </div>
            </div>

            @if($reports->isEmpty())
                <div class="card card-tangani p-5 text-center small text-muted">Tidak ada laporan ulasan pada filter ini.</div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach($reports as $report)
                        <div class="card card-tangani p-4">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <span class="badge badge-soft-warning me-1">{{ $report->reason_label }}</span>
                                    <span class="small text-muted">Dilaporkan oleh <strong>{{ $report->reporter?->name }}</strong> ({{ $report->reporter?->role }}) • {{ $report->created_at->translatedFormat('d M Y') }}</span>
                                </div>
                                <span class="badge {{ $report->status === 'pending' ? 'badge-soft-danger' : ($report->status === 'resolved' ? 'badge-soft-success' : 'badge-soft-secondary') }}">
                                    {{ $report->status }}
                                </span>
                            </div>

                            <div class="border rounded-3 p-3 bg-light mb-2 small">
                                <div class="fw-semibold mb-1">
                                    Ulasan pada {{ $report->review?->provider?->business_name }} — oleh {{ $report->review?->user?->name }}
                                    ({{ $report->review?->status }})
                                </div>
                                <div class="mb-1">@include('partials.rating-stars', ['rating' => $report->review?->rating ?? 0])</div>
                                <p class="mb-0 text-secondary">{{ $report->review?->comment }}</p>
                            </div>

                            <div class="small mb-3">
                                <strong>Keterangan pelapor:</strong> {{ $report->reason_detail }}
                            </div>

                            @if($report->admin_note)
                                <div class="small text-muted bg-light rounded p-2 mb-3">
                                    <strong>Catatan admin:</strong> {{ $report->admin_note }}
                                    @if($report->reviewer) — {{ $report->reviewer->name }}@endif
                                </div>
                            @endif

                            <form method="POST" action="{{ route('admin.reports.update', $report) }}" class="row g-2 align-items-end">
                                @csrf @method('PATCH')
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold mb-1">Status Laporan</label>
                                    <select name="status" class="form-select form-select-sm" required>
                                        <option value="reviewed" @selected($report->status === 'reviewed')>reviewed</option>
                                        <option value="resolved" @selected($report->status === 'resolved')>resolved</option>
                                        <option value="rejected" @selected($report->status === 'rejected')>rejected</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">Catatan Admin (wajib)</label>
                                    <input type="text" name="admin_note" class="form-control form-control-sm" required value="{{ $report->admin_note }}" placeholder="Alasan keputusan peninjauan...">
                                </div>
                                <div class="col-md-3 d-grid">
                                    <button type="submit" class="btn btn-tangani btn-sm">Simpan Keputusan</button>
                                </div>
                                @if($report->review && $report->review->isVisible())
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="hide_review" value="1" id="hide-{{ $report->id }}">
                                            <label class="form-check-label small text-danger" for="hide-{{ $report->id }}">
                                                Sembunyikan ulasan ini sekaligus (rating rata-rata teknisi akan dihitung ulang)
                                            </label>
                                        </div>
                                    </div>
                                @endif
                            </form>
                        </div>
                    @endforeach
                </div>
                <div class="mt-3">{{ $reports->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
