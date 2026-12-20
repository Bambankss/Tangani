<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use App\Models\Review;
use App\Services\RatingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function store(Request $request, Provider $provider, RatingService $ratingService): RedirectResponse
    {
        abort_unless($request->user()->isCustomer() && $request->user()->isActive(), 403);
        abort_unless($provider->isPubliclyVisible(), 404);

        $exists = Review::where('provider_id', $provider->id)
            ->where('user_id', $request->user()->id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['review' => 'Anda sudah memberikan ulasan untuk teknisi ini. Silakan edit ulasan Anda.']);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1500'],
        ]);

        Review::create([
            'provider_id' => $provider->id,
            'user_id' => $request->user()->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'status' => Review::STATUS_VISIBLE,
        ]);

        $ratingService->recalculate($provider);

        return redirect()
            ->route('providers.show', $provider->slug)
            ->with('success', 'Terima kasih! Ulasan Anda berhasil ditambahkan.');
    }

    public function update(Request $request, Review $review, RatingService $ratingService): RedirectResponse
    {
        Gate::authorize('update', $review);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1500'],
        ]);

        $review->update([
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        $ratingService->recalculate($review->provider);

        return back()->with('success', 'Ulasan Anda berhasil diperbarui.');
    }

    public function destroy(Review $review, RatingService $ratingService): RedirectResponse
    {
        Gate::authorize('delete', $review);

        $provider = $review->provider;
        $review->delete();
        $ratingService->recalculate($provider);

        return back()->with('success', 'Ulasan Anda berhasil dihapus.');
    }
}
