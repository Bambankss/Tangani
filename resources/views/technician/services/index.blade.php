@extends('layouts.app')

@section('title', 'Kelola Layanan — TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('technician.partials.sidebar')
        </div>
        <div class="col-lg-9">
            @include('technician.partials.stepper')
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h1 class="h5 fw-bold mb-0">Layanan & Informasi Harga</h1>
                    <p class="small tgn-muted mb-0">Tambahkan layanan lengkap dengan tipe harga, satuan, dan hingga 3 gambar.</p>
                </div>
                <a href="{{ route('technician.services.create') }}" class="btn btn-tangani btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
                </a>
            </div>

            @if($services->isEmpty())
                <div class="tgn-card p-5 text-center">
                    <i class="bi bi-list-check fs-1 tgn-text-deep mb-2 d-block"></i>
                    <p class="small tgn-muted mb-3">Anda belum menambahkan layanan apa pun.</p>
                    <a href="{{ route('technician.services.create') }}" class="btn btn-tangani btn-sm">Tambah Layanan Pertama</a>
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach($services as $service)
                        <div class="tgn-card p-4">
                            <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                                <div>
                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                        <span class="tgn-chip" style="font-size: 0.72rem; padding: 0.18rem 0.55rem;">{{ $service->category?->display_name }}</span>
                                        <span class="badge {{ $service->is_available ? 'badge-tgn-active' : 'badge-tgn-draft' }}">
                                            <i class="bi {{ $service->is_available ? 'bi-check-circle' : 'bi-pause-circle' }} me-1"></i>{{ $service->is_available ? 'Tersedia' : 'Nonaktif' }}
                                        </span>
                                    </div>
                                    <h2 class="h6 fw-bold mb-1">{{ $service->name }}</h2>
                                    @if($service->description)
                                        <p class="small tgn-muted mb-2">{{ $service->description }}</p>
                                    @endif
                                    @if($service->images->isNotEmpty())
                                        <div class="d-flex flex-wrap gap-2 mt-2">
                                            @foreach($service->images as $img)
                                                <img src="{{ $img->url }}" alt="{{ $service->name }}" class="service-thumb">
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <div class="text-md-end flex-shrink-0">
                                    <div class="small tgn-muted">{{ $service->price_type_label }}</div>
                                    <div class="tgn-price fs-6">{{ $service->formatted_price }}</div>
                                    <div class="small tgn-muted mb-3">{{ $service->price_unit }}</div>

                                    <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                        <a href="{{ route('technician.services.edit', $service) }}" class="btn btn-outline-tangani btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('technician.services.toggle', $service) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-tgn-ghost btn-sm">
                                                {{ $service->is_available ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('technician.services.destroy', $service) }}" data-confirm="Hapus layanan '{{ $service->name }}' beserta seluruh gambarnya?">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-tgn-outline-dark btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
