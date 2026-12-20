@extends('layouts.app')

@section('title', 'Kelola Kategori — Admin TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('admin.partials.sidebar')
        </div>
        <div class="col-lg-9">
            <h1 class="h5 fw-bold mb-3">Pengelolaan Kategori & Subkategori</h1>

            <div class="tgn-card p-4 mb-4">
                <h2 class="h6 fw-bold mb-3">Tambah Kategori / Subkategori</h2>
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Nama</label>
                            <input type="text" name="name" class="form-control form-control-sm" required placeholder="Contoh: Servis TV">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Induk (opsional)</label>
                            <select name="parent_id" class="form-select form-select-sm">
                                <option value="">— Kategori Induk —</option>
                                @foreach($categories as $parent)
                                    <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Ikon Bootstrap</label>
                            <input type="text" name="icon" class="form-control form-control-sm" placeholder="bi-tools" value="bi-tools">
                        </div>
                        <div class="col-md-2">
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="newCatActive" checked>
                                <label class="form-check-label small" for="newCatActive">Aktif</label>
                            </div>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-tangani btn-sm">Tambah</button>
                        </div>
                        <div class="col-12">
                            <input type="text" name="description" class="form-control form-control-sm" placeholder="Deskripsi singkat (opsional)">
                        </div>
                    </div>
                </form>
            </div>

            <div class="d-flex flex-column gap-3">
                @foreach($categories as $parent)
                    <div class="tgn-card p-3 p-md-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi {{ $parent->icon ?: 'bi-tools' }} tgn-text-deep fs-5"></i>
                                <span class="fw-bold">{{ $parent->name }}</span>
                                <span class="badge {{ $parent->is_active ? 'badge-tgn-active' : 'badge-tgn-draft' }}">
                                    {{ $parent->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                <span class="small tgn-muted">({{ $parent->children->count() }} subkategori)</span>
                            </div>
                            <div class="d-flex gap-2">
                                <form method="POST" action="{{ route('admin.categories.toggle', $parent) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-tgn-ghost btn-sm">{{ $parent->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.categories.destroy', $parent) }}" data-confirm="Hapus kategori '{{ $parent->name }}'?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-tgn-outline-dark btn-sm">Hapus</button>
                                </form>
                            </div>
                        </div>

                        @if($parent->children->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-sm table-hover align-middle mb-0 small">
                                    <thead>
                                        <tr>
                                            <th>Subkategori</th>
                                            <th>Layanan Terkait</th>
                                            <th>Status</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($parent->children as $child)
                                            <tr>
                                                <td class="ps-3">{{ $child->name }}</td>
                                                <td class="tgn-muted">{{ $child->services_count }} layanan</td>
                                                <td>
                                                    <span class="badge {{ $child->is_active ? 'badge-tgn-active' : 'badge-tgn-draft' }}">
                                                        {{ $child->is_active ? 'Aktif' : 'Nonaktif' }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <form method="POST" action="{{ route('admin.categories.toggle', $child) }}" class="d-inline">
                                                        @csrf @method('PATCH')
                                                        <button type="submit" class="btn btn-tgn-ghost btn-sm py-0 px-2">{{ $child->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.categories.destroy', $child) }}" class="d-inline" data-confirm="Hapus subkategori '{{ $child->name }}'?">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-tgn-outline-dark btn-sm py-0 px-2">Hapus</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
