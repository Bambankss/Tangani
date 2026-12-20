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
                <div>
                    <h1 class="h5 fw-bold mb-0">Moderasi Laporan Ulasan</h1>
                    <p class="small tgn-muted mb-0">Klik tombol <strong>Tinjau</strong> untuk membaca isi ulasan lengkap dan mencatat keputusan moderasi.</p>
                </div>
                <div class="d-flex flex-wrap gap-1">
                    @foreach(['' => 'Semua', 'pending' => 'Pending', 'reviewed' => 'Reviewed', 'resolved' => 'Resolved', 'rejected' => 'Rejected'] as $val => $label)
                        <a href="{{ $val === '' ? route('admin.reports.index') : route('admin.reports.index', ['status' => $val]) }}"
                           class="btn btn-sm {{ $status === $val ? 'btn-tangani' : 'btn-outline-tangani' }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            <div class="tgn-disclaimer mb-3">
                <i class="bi bi-shield-check me-1"></i>
                <strong>Kebijakan Moderasi:</strong> Jangan menyembunyikan ulasan hanya karena rating rendah atau komentar negatif. Tindakan moderasi wajib berdasarkan pelanggaran aturan platform dengan catatan yang jelas.
            </div>

            @if($reports->isEmpty())
                <div class="tgn-card p-5 text-center small tgn-muted">
                    <i class="bi bi-flag fs-2 tgn-text-deep d-block mb-2"></i>
                    Tidak ada laporan ulasan pada filter ini.
                </div>
            @else
                <div class="tgn-card overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead>
                                <tr>
                                    <th>Teknisi & Ulasan</th>
                                    <th>Alasan</th>
                                    <th>Pelapor</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reports as $report)
                                    <tr class="{{ $report->status === 'pending' ? 'row-pending' : '' }}">
                                        <td style="min-width: 220px;">
                                            <div class="fw-bold">{{ $report->review?->provider?->business_name }}</div>
                                            <div class="tgn-muted text-truncate" style="max-width: 260px;">
                                                {{ $report->review?->rating }}★ — {{ $report->review?->comment }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="tgn-chip" style="font-size: 0.72rem; padding: 0.16rem 0.55rem;">
                                                {{ $report->reason_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="fw-medium">{{ $report->reporter?->name }}</div>
                                            <div class="tgn-muted" style="font-size: 0.74rem;">
                                                {{ $report->reporter?->role }} • {{ $report->created_at->translatedFormat('d M Y') }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge {{ $report->status === 'pending' ? 'badge-tgn-alert' : ($report->status === 'resolved' ? 'badge-tgn-active' : 'badge-tgn-draft') }}">
                                                <i class="bi {{ $report->status === 'pending' ? 'bi-exclamation-triangle' : ($report->status === 'resolved' ? 'bi-check-circle' : 'bi-clock') }} me-1"></i>{{ $report->status }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <button type="button"
                                                    class="btn btn-sm {{ $report->status === 'pending' ? 'btn-tangani' : 'btn-outline-tangani' }} js-review-report-btn"
                                                    data-action="{{ route('admin.reports.update', $report) }}"
                                                    data-provider="{{ $report->review?->provider?->business_name }}"
                                                    data-reviewer="{{ $report->review?->user?->name }}"
                                                    data-rating="{{ $report->review?->rating ?? 0 }}"
                                                    data-comment="{{ $report->review?->comment }}"
                                                    data-review-status="{{ $report->review?->status }}"
                                                    data-review-visible="{{ ($report->review && $report->review->isVisible()) ? '1' : '0' }}"
                                                    data-reporter="{{ $report->reporter?->name }} ({{ $report->reporter?->role }})"
                                                    data-reason="{{ $report->reason_label }}"
                                                    data-detail="{{ $report->reason_detail }}"
                                                    data-status="{{ $report->status }}"
                                                    data-note="{{ $report->admin_note }}">
                                                <i class="bi bi-search me-1"></i>Tinjau
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="mt-3">{{ $reports->links() }}</div>
            @endif
        </div>
    </div>
</div>

<!-- Admin Review Report Modal -->
<div class="modal fade" id="adminReportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" id="adminReportForm" action="">
                @csrf @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title h6 fw-bold mb-0"><i class="bi bi-shield-check me-2"></i>Tinjau Laporan Ulasan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="tgn-disclaimer mb-3">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        <strong>Pengingat Kebijakan:</strong> Jangan sembunyikan ulasan hanya karena rating rendah atau komentar negatif yang masih wajar.
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <div class="tgn-inner-box p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small fw-bold" id="modalProvider"></span>
                                    <span class="badge badge-tgn-draft" id="modalReviewStatus"></span>
                                </div>
                                <div class="small tgn-muted mb-2">
                                    Oleh <strong id="modalReviewer"></strong> • Rating <strong id="modalRating"></strong>/5
                                </div>
                                <p class="small mb-0" id="modalComment" style="white-space: pre-line;"></p>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="tgn-inner-box p-3 h-100">
                                <div class="small fw-bold tgn-text-deep mb-1">Detail Laporan</div>
                                <div class="mb-2"><span class="tgn-chip" id="modalReason" style="font-size: 0.72rem;"></span></div>
                                <div class="small tgn-muted mb-1">Pelapor: <strong id="modalReporter"></strong></div>
                                <p class="small mb-0" id="modalDetail" style="white-space: pre-line;"></p>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Status Laporan</label>
                            <select name="status" id="modalStatusSelect" class="form-select form-select-sm" required>
                                <option value="reviewed">reviewed</option>
                                <option value="resolved">resolved</option>
                                <option value="rejected">rejected</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Catatan Keputusan Admin <span class="tgn-muted">(wajib)</span></label>
                            <input type="text" name="admin_note" id="modalAdminNote" class="form-control form-control-sm" required minlength="5" placeholder="Jelaskan dasar keputusan peninjauan...">
                        </div>
                        <div class="col-12" id="modalHideWrapper">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="hide_review" value="1" id="modalHideReview">
                                <label class="form-check-label small fw-semibold" for="modalHideReview">
                                    Sembunyikan ulasan ini sekaligus (rating rata-rata teknisi akan otomatis dihitung ulang)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-tgn-ghost btn-sm" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-tangani btn-sm">Simpan Keputusan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('adminReportModal');
    if (!modalEl) return;

    const modal = new bootstrap.Modal(modalEl);
    const form = document.getElementById('adminReportForm');
    const statusSelect = document.getElementById('modalStatusSelect');
    const hideWrapper = document.getElementById('modalHideWrapper');
    const hideCheck = document.getElementById('modalHideReview');

    document.querySelectorAll('.js-review-report-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            form.action = btn.dataset.action;
            document.getElementById('modalProvider').textContent = btn.dataset.provider || '-';
            document.getElementById('modalReviewer').textContent = btn.dataset.reviewer || '-';
            document.getElementById('modalRating').textContent = btn.dataset.rating || '0';
            document.getElementById('modalComment').textContent = btn.dataset.comment || '';
            document.getElementById('modalReviewStatus').textContent = btn.dataset.reviewStatus || '';
            document.getElementById('modalReporter').textContent = btn.dataset.reporter || '-';
            document.getElementById('modalReason').textContent = btn.dataset.reason || '';
            document.getElementById('modalDetail').textContent = btn.dataset.detail || '';
            document.getElementById('modalAdminNote').value = btn.dataset.note || '';

            const curStatus = btn.dataset.status;
            statusSelect.value = ['reviewed', 'resolved', 'rejected'].includes(curStatus) ? curStatus : 'resolved';

            hideCheck.checked = false;
            hideWrapper.style.display = btn.dataset.reviewVisible === '1' ? '' : 'none';

            modal.show();
        });
    });
});
</script>
@endpush
