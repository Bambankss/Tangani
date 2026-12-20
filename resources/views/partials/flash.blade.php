@if(session('success') || $errors->any())
<div class="container mt-3">
    @if(session('success'))
        <div class="alert tgn-alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-0" role="alert">
            <i class="bi bi-check-circle-fill flex-shrink-0"></i>
            <div class="small fw-medium">{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert tgn-alert-error alert-dismissible fade show mb-0" role="alert">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-triangle-fill mt-1 flex-shrink-0" style="color: var(--tgn-aqua);"></i>
                <div>
                    <div class="fw-semibold small mb-1">Terjadi kesalahan:</div>
                    <ul class="mb-0 ps-3 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
</div>
@endif
