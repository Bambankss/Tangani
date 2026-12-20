@extends('layouts.app')

@section('title', 'Kelola Profil Teknisi — Admin TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('admin.partials.sidebar')
        </div>
        <div class="col-lg-9">
            <h1 class="h5 fw-bold mb-3">Pengelolaan Profil Teknisi</h1>

            <form method="GET" class="tgn-card p-3 mb-3">
                <div class="row g-2">
                    <div class="col-md-7">
                        <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama usaha atau pemilik...">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="published" @selected($status === 'published')>Published</option>
                            <option value="draft" @selected($status === 'draft')>Draft</option>
                            <option value="suspended" @selected($status === 'suspended')>Suspended</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-tangani btn-sm">Filter</button>
                    </div>
                </div>
            </form>

            <div class="tgn-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead>
                            <tr>
                                <th>Usaha</th>
                                <th>Layanan / Ulasan</th>
                                <th>Status</th>
                                <th class="text-end">Ubah Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($providers as $provider)
                                <tr>
                                    <td>
                                        <a href="{{ route('providers.show', $provider->slug) }}" target="_blank" rel="noopener" class="fw-semibold text-decoration-none" style="color: var(--tgn-abyss);">
                                            {{ $provider->business_name }}
                                        </a>
                                        <div class="tgn-muted">{{ $provider->user?->name }} • {{ $provider->village?->name }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $provider->services_count }} layanan</div>
                                        <div class="tgn-muted">{{ $provider->rating_count > 0 ? '★ ' . number_format($provider->rating_avg, 1) . ' (' . $provider->rating_count . ')' : 'Belum ada ulasan' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $provider->status === 'published' ? 'badge-tgn-active' : ($provider->status === 'suspended' ? 'badge-tgn-alert' : 'badge-tgn-draft') }}">
                                            {{ $provider->status }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <form method="POST" action="{{ route('admin.providers.status', $provider) }}" class="d-inline-flex gap-1"
                                              data-confirm="Ubah status profil '{{ $provider->business_name }}'?">
                                            @csrf @method('PATCH')
                                            <select name="status" class="form-select form-select-sm" style="width: auto;">
                                                <option value="published" @selected($provider->status === 'published')>published</option>
                                                <option value="draft" @selected($provider->status === 'draft')>draft</option>
                                                <option value="suspended" @selected($provider->status === 'suspended')>suspended</option>
                                            </select>
                                            <button type="submit" class="btn btn-outline-tangani btn-sm">Simpan</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-3">{{ $providers->links() }}</div>
        </div>
    </div>
</div>
@endsection
