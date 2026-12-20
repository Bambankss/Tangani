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

            <!-- Add Category Form -->
            <div class="card card-tangani p-4 mb-4">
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

            <!-- Category Tree -->
            <div class="d-flex flex-column gap-3">
                @foreach($categories as $parent)
                    <div class="card card-tangani p-3 p-md-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi {{ $parent->icon ?: 'bi-tools' }} text-tangani fs-5"></i>
                                <span class="fw-bold">{{ $parent->name }}</span>
                                <span class="badge {{ $parent->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                    {{ $parent->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                <span class="small text-muted">({{ $parent->children->count() }} subkategori)</span>
                            </div>
                            <div class="d-flex gap-2">
                                <form method="POST" action="{{ route('admin.categories.toggle', $parent) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-light border btn-sm">{{ $parent->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.categories.destroy', $parent) }}" onsubmit="return confirm('Hapus kategori {{ $parent->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </div>

                        @if($parent->children->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0 small">
                                    <thead class="table-light">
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
                                                <td class="text-muted">{{ $child->services_count }} layanan</td>
                                                <td>
                                                    <span class="badge {{ $child->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                                        {{ $child->is_active ? 'Aktif' : 'Nonaktif' }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <form method="POST" action="{{ route('admin.categories.toggle', $child) }}" class="d-inline">
                                                        @csrf @method('PATCH')
                                                        <button type="submit" class="btn btn-light border btn-sm py-0 px-2">{{ $child->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.categories.destroy', $child) }}" class="d-inline" onsubmit="return confirm('Hapus subkategori {{ $child->name }}?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2">Hapus</button>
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
