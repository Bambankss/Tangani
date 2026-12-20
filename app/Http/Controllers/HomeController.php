<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\District;
use App\Models\Provider;
use App\Models\Review;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->active()
            ->roots()
            ->with(['activeChildren' => fn ($q) => $q->withCount([
                'services as active_provider_count' => fn ($sq) => $sq
                    ->where('is_available', true)
                    ->whereHas('provider', fn ($pq) => $pq->publiclyVisible()),
            ])])
            ->orderBy('name')
            ->get();

        $districts = District::orderBy('name')->get();

        $featuredProviders = Provider::query()
            ->publiclyVisible()
            ->with(['user', 'village.district', 'serviceAreas.district', 'availableServices.category.parent'])
            ->orderByDesc('rating_avg')
            ->orderByDesc('rating_count')
            ->orderByDesc('updated_at')
            ->take(6)
            ->get();

        $stats = [
            'providers' => Provider::publiclyVisible()->count(),
            'categories' => Category::active()->whereNotNull('parent_id')->count(),
            'districts' => $districts->count(),
            'reviews' => Review::visible()->count(),
        ];

        return view('home', compact('categories', 'districts', 'featuredProviders', 'stats'));
    }
}
