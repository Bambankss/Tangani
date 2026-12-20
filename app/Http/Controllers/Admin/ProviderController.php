<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProviderController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');

        $providers = Provider::query()
            ->with(['user', 'village.district'])
            ->withCount(['services', 'reviews'])
            ->when($search !== '', function ($q) use ($search) {
                $needle = '%' . mb_strtolower($search) . '%';
                $q->whereRaw('LOWER(business_name) LIKE ?', [$needle])
                    ->orWhereHas('user', fn ($uq) => $uq->whereRaw('LOWER(name) LIKE ?', [$needle]));
            })
            ->when(in_array($status, [Provider::STATUS_DRAFT, Provider::STATUS_PUBLISHED, Provider::STATUS_SUSPENDED], true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.providers.index', compact('providers', 'search', 'status'));
    }

    public function updateStatus(Request $request, Provider $provider): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:draft,published,suspended'],
        ]);

        $provider->update(['status' => $validated['status']]);

        return back()->with('success', "Status profil {$provider->business_name} diubah menjadi {$validated['status']}.");
    }
}
