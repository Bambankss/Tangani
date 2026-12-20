@extends('layouts.app')

@section('title', 'Dashboard Admin — TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('admin.partials.sidebar')
        </div>
        <div class="col-lg-9">
            <h1 class="h4 fw-bold mb-1">Dashboard Admin</h1>
            <p class="small text-muted mb-4">Pantau akun, kategori, profil teknisi, serta antrean laporan dan moderasi ulasan.</p>

            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="small text-muted">Total Pengguna</div>
                        <div class="fs-3 fw-bold text-tangani">{{ $stats['users'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="small text-muted">Teknisi Publik</div>
                        <div class="fs-3 fw-bold text-success">{{ $stats['providers_published'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="small text-muted">Ulasan Tampil</div>
                        <div class="fs-3 fw-bold text-tangani">{{ $stats['reviews_visible'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="small text-muted">Laporan Pending</div>
                        <div class="fs-3 fw-bold {{ $stats['pending_reports'] > 0 ? 'text-danger' : 'text-muted' }}">{{ $stats['pending_reports'] }}</div>
                    </div>
                </div>
            </div>

            <div class="card card-tangani p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Laporan Ulasan Menunggu Tinjauan</h2>
                    <a href="{{ route('admin.reports.index') }}" class="small text-tangani text-decoration-none">Lihat Semua</a>
                </div>
                @if($pendingReports->isEmpty())
                    <p class="small text-muted mb-0">Tidak ada laporan pending saat ini.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Teknisi</th>
                                    <th>Alasan</th>
                                    <th>Pelapor</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingReports as $rep)
                                    <tr>
                                        <td class="fw-semibold">{{ $rep->review?->provider?->business_name }}</td>
                                        <td><span class="badge badge-soft-warning">{{ $rep->reason_label }}</span></td>
                                        <td>{{ $rep->reporter?->name }}</td>
                                        <td class="text-muted">{{ $rep->created_at->translatedFormat('d M Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="card card-tangani p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Teknisi Terbaru</h2>
                    <a href="{{ route('admin.providers.index') }}" class="small text-tangani text-decoration-none">Kelola Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Usaha</th>
                                <th>Lokasi Usaha</th>
                                <th>Status</th>
                                <th>Rating</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentProviders as $prov)
                                <tr>
                                    <td class="fw-semibold">{{ $prov->business_name }}</td>
                                    <td class="text-muted">{{ $prov->village?->name }}, {{ $prov->village?->district?->name }}</td>
                                    <td><span class="badge {{ $prov->status === 'published' ? 'badge-soft-success' : ($prov->status === 'suspended' ? 'badge-soft-danger' : 'badge-soft-warning') }}">{{ $prov->status }}</span></td>
                                    <td>{{ $prov->rating_count > 0 ? number_format($prov->rating_avg, 1) . ' (' . $prov->rating_count . ')' : 'Baru' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
