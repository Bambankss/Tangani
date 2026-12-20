<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $recentReviews = $user->reviews()->with('provider')->latest()->take(5)->get();
        $totalReviews = $user->reviews()->count();
        $totalReports = $user->reviewReports()->count();

        return view('customer.dashboard', compact('user', 'recentReviews', 'totalReviews', 'totalReports'));
    }

    public function editProfile(Request $request): View
    {
        return view('customer.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['email'] = strtolower($validated['email']);
        $user->update($validated);

        return back()->with('success', 'Profil pelanggan berhasil diperbarui.');
    }

    public function reviews(Request $request): View
    {
        $reviews = $request->user()
            ->reviews()
            ->with('provider')
            ->latest()
            ->paginate(10);

        return view('customer.reviews', compact('reviews'));
    }
}
