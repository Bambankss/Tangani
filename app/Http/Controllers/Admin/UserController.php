<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $role = $request->query('role', '');
        $status = $request->query('status', '');

        $users = User::query()
            ->with('provider')
            ->when($search !== '', function ($q) use ($search) {
                $needle = '%' . mb_strtolower($search) . '%';
                $q->where(function ($sub) use ($needle) {
                    $sub->whereRaw('LOWER(name) LIKE ?', [$needle])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$needle]);
                });
            })
            ->when(in_array($role, [User::ROLE_CUSTOMER, User::ROLE_TECHNICIAN, User::ROLE_ADMIN], true), fn ($q) => $q->where('role', $role))
            ->when(in_array($status, [User::STATUS_ACTIVE, User::STATUS_SUSPENDED], true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'role', 'status'));
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['status' => 'Anda tidak dapat menonaktifkan akun admin Anda sendiri.']);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:active,suspended'],
        ]);

        $user->update(['status' => $validated['status']]);

        $msg = $validated['status'] === User::STATUS_ACTIVE
            ? "Akun {$user->name} berhasil diaktifkan kembali."
            : "Akun {$user->name} telah dinonaktifkan (suspended).";

        return back()->with('success', $msg);
    }
}
