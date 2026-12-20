@extends('layouts.app')

@section('title', 'Kelola Pengguna — Admin TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('admin.partials.sidebar')
        </div>
        <div class="col-lg-9">
            <h1 class="h5 fw-bold mb-3">Pengelolaan Akun Pengguna</h1>

            <form method="GET" class="tgn-card p-3 mb-3">
                <div class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama atau email...">
                    </div>
                    <div class="col-md-3">
                        <select name="role" class="form-select form-select-sm">
                            <option value="">Semua Role</option>
                            <option value="customer" @selected($role === 'customer')>Customer</option>
                            <option value="technician" @selected($role === 'technician')>Technician</option>
                            <option value="admin" @selected($role === 'admin')>Admin</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Status</option>
                            <option value="active" @selected($status === 'active')>Active</option>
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
                                <th>Nama & Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $user->name }}</div>
                                        <div class="tgn-muted">{{ $user->email }}</div>
                                    </td>
                                    <td><span class="tgn-chip" style="font-size: 0.72rem; padding: 0.18rem 0.55rem;">{{ $user->role }}</span></td>
                                    <td>
                                        <span class="badge {{ $user->isActive() ? 'badge-tgn-active' : 'badge-tgn-alert' }}">
                                            <i class="bi {{ $user->isActive() ? 'bi-check-circle' : 'bi-slash-circle' }} me-1"></i>{{ $user->status }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        @if($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.status', $user) }}" class="d-inline"
                                                  data-confirm="{{ $user->isActive() ? "Nonaktifkan (suspend) akun '{$user->name}'?" : "Aktifkan kembali akun '{$user->name}'?" }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $user->isActive() ? 'suspended' : 'active' }}">
                                                <button type="submit" class="btn btn-sm {{ $user->isActive() ? 'btn-tgn-outline-dark' : 'btn-outline-tangani' }}">
                                                    {{ $user->isActive() ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        @else
                                            <span class="tgn-muted fst-italic">Anda</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-3">{{ $users->links() }}</div>
        </div>
    </div>
</div>
@endsection
