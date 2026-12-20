<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $provider = $request->user()->provider()->with([
            'village.district',
            'services',
            'serviceAreas',
        ])->firstOrFail();

        $recentReviews = $provider->reviews()
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'services' => $provider->services()->count(),
            'available_services' => $provider->services()->where('is_available', true)->count(),
            'areas' => $provider->serviceAreas()->count(),
            'hidden_reviews' => $provider->reviews()->where('status', Review::STATUS_HIDDEN)->count(),
        ];

        $missingForPublish = $provider->canPublish();

        return view('technician.dashboard', compact('provider', 'recentReviews', 'stats', 'missingForPublish'));
    }
}
