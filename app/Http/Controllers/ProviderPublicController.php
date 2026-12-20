<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use App\Models\Review;
use App\Models\ReviewReport;
use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProviderPublicController extends Controller
{
    public function show(Request $request, string $slug, RecommendationService $recommendationService): View
    {
        $provider = Provider::query()
            ->where('slug', $slug)
            ->with([
                'user',
                'village.district',
                'serviceAreas.district',
                'availableServices.category.parent',
                'availableServices.images',
            ])
            ->firstOrFail();

        $viewer = $request->user();
        $canPreview = $viewer && ($viewer->isAdmin() || $viewer->id === $provider->user_id);

        if (! $provider->isPubliclyVisible() && ! $canPreview) {
            abort(404);
        }

        $reviews = $provider->visibleReviews()
            ->with('user')
            ->latest()
            ->paginate(6)
            ->withQueryString();

        $ratingCountsRaw = $provider->visibleReviews()
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating')
            ->all();

        $ratingDistribution = [];
        for ($star = 5; $star >= 1; $star--) {
            $ratingDistribution[$star] = (int) ($ratingCountsRaw[$star] ?? 0);
        }

        $userReview = null;
        $reportedReviewIds = [];

        if ($viewer) {
            $userReview = Review::query()
                ->where('provider_id', $provider->id)
                ->where('user_id', $viewer->id)
                ->first();

            $reportedReviewIds = ReviewReport::query()
                ->where('reporter_id', $viewer->id)
                ->where('status', ReviewReport::STATUS_PENDING)
                ->whereIn('review_id', $reviews->pluck('id'))
                ->pluck('review_id')
                ->all();
        }

        $groupedAreas = $provider->serviceAreas
            ->sortBy(fn ($v) => $v->district->name . '-' . $v->name)
            ->groupBy(fn ($v) => $v->district->name);

        $similarProviders = $recommendationService->similarTo($provider, 5);

        return view('providers.show', compact(
            'provider',
            'reviews',
            'ratingDistribution',
            'userReview',
            'reportedReviewIds',
            'groupedAreas',
            'similarProviders',
            'canPreview'
        ));
    }
}
