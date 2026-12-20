<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\District;
use App\Models\Provider;
use App\Models\ProviderService;
use App\Models\Village;
use App\Services\RecommendationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request, RecommendationService $recommendationService): View
    {
        $q = trim((string) $request->query('q', ''));
        $categoryId = $request->integer('category_id') ?: null;
        $subcategoryId = $request->integer('subcategory_id') ?: null;
        $districtId = $request->integer('district_id') ?: null;
        $villageId = $request->integer('village_id') ?: null;

        // Support unified location parameter from hero search bar (e.g. "district:1" or "village:12")
        $locationParam = (string) $request->query('location', '');
        if (! $districtId && ! $villageId && $locationParam !== '') {
            if (str_starts_with($locationParam, 'village:')) {
                $villageId = (int) substr($locationParam, 8) ?: null;
                if ($villageId) {
                    $districtId = Village::where('id', $villageId)->value('district_id');
                }
            } elseif (str_starts_with($locationParam, 'district:')) {
                $districtId = (int) substr($locationParam, 9) ?: null;
            }
        }
        $minPrice = $request->filled('min_price') ? max(0, (int) $request->query('min_price')) : null;
        $maxPrice = $request->filled('max_price') ? max(0, (int) $request->query('max_price')) : null;
        $minRating = $request->filled('min_rating') ? (float) $request->query('min_rating') : null;
        $sort = (string) $request->query('sort', 'relevance');

        // Resolve category filter IDs
        $categoryFilterIds = [];
        if ($subcategoryId) {
            $categoryFilterIds = [$subcategoryId];
        } elseif ($categoryId) {
            $childIds = Category::where('parent_id', $categoryId)->pluck('id')->all();
            $categoryFilterIds = array_merge([$categoryId], $childIds);
        }

        // Resolve village filter if district is selected without specific village
        $query = Provider::query()
            ->publiclyVisible()
            ->with([
                'user',
                'village.district',
                'serviceAreas.district',
                'availableServices.category.parent',
            ]);

        if ($q !== '') {
            $needle = '%' . mb_strtolower($q) . '%';
            $query->where(function (Builder $sub) use ($needle) {
                $sub->whereRaw('LOWER(providers.business_name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(COALESCE(providers.description, \'\')) LIKE ?', [$needle])
                    ->orWhereHas('availableServices', function (Builder $sq) use ($needle) {
                        $sq->whereRaw('LOWER(name) LIKE ?', [$needle])
                            ->orWhereRaw('LOWER(COALESCE(description, \'\')) LIKE ?', [$needle]);
                    });
            });
        }

        if (! empty($categoryFilterIds)) {
            $query->whereHas('availableServices', function (Builder $sq) use ($categoryFilterIds) {
                $sq->whereIn('category_id', $categoryFilterIds);
            });
        }

        if ($villageId) {
            $query->whereHas('serviceAreas', fn (Builder $aq) => $aq->where('villages.id', $villageId));
        } elseif ($districtId) {
            $query->whereHas('serviceAreas', fn (Builder $aq) => $aq->where('villages.district_id', $districtId));
        }

        // FR-08 effective price range overlap filter across fixed, range, starting_from
        if ($minPrice !== null || $maxPrice !== null) {
            $query->whereHas('availableServices', function (Builder $sq) use ($categoryFilterIds, $minPrice, $maxPrice) {
                if (! empty($categoryFilterIds)) {
                    $sq->whereIn('category_id', $categoryFilterIds);
                }
                if ($maxPrice !== null) {
                    $sq->where('price_min', '<=', $maxPrice);
                }
                if ($minPrice !== null) {
                    $sq->where(function (Builder $pq) use ($minPrice) {
                        $pq->where('price_type', ProviderService::PRICE_STARTING_FROM)
                            ->orWhereRaw('COALESCE(price_max, price_min) >= ?', [$minPrice]);
                    });
                }
            });
        }

        if ($minRating !== null && $minRating > 0) {
            $query->where('rating_count', '>', 0)->where('rating_avg', '>=', $minRating);
        }

        // Add price summary subqueries for accurate sorting
        $query->addSelect('providers.*');
        $query->selectSub(
            ProviderService::selectRaw('MIN(price_min)')
                ->whereColumn('provider_services.provider_id', 'providers.id')
                ->where('is_available', true)
                ->when(! empty($categoryFilterIds), fn ($sq) => $sq->whereIn('category_id', $categoryFilterIds)),
            'min_available_price'
        );
        $query->selectSub(
            ProviderService::selectRaw('MAX(COALESCE(price_max, price_min))')
                ->whereColumn('provider_services.provider_id', 'providers.id')
                ->where('is_available', true)
                ->when(! empty($categoryFilterIds), fn ($sq) => $sq->whereIn('category_id', $categoryFilterIds)),
            'max_available_price'
        );

        // Apply sorting (FR-08: new technicians with 0 reviews stay in results!)
        match ($sort) {
            'rating_desc' => $query
                ->orderByRaw('CASE WHEN rating_count > 0 THEN 0 ELSE 1 END ASC')
                ->orderByDesc('rating_avg')
                ->orderByDesc('rating_count')
                ->orderByDesc('updated_at'),
            'price_asc' => $query
                ->orderByRaw('CASE WHEN min_available_price IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('min_available_price')
                ->orderByDesc('rating_avg'),
            'price_desc' => $query
                ->orderByRaw('CASE WHEN max_available_price IS NULL THEN 1 ELSE 0 END ASC')
                ->orderByDesc('max_available_price')
                ->orderByDesc('rating_avg'),
            default => $query
                ->orderByRaw('CASE WHEN rating_count > 0 THEN rating_avg ELSE 3.0 END DESC')
                ->orderByDesc('rating_count')
                ->orderByDesc('updated_at'),
        };

        $providers = $query->paginate(9)->withQueryString();

        // FR-09 rule-based recommendation when category/subcategory/area context is present
        $recommendations = $recommendationService->recommend([
            'category_id' => $categoryId,
            'subcategory_id' => $subcategoryId,
            'district_id' => $districtId,
            'village_id' => $villageId,
            'min_price' => $minPrice,
            'max_price' => $maxPrice,
        ], 5);

        $categories = Category::active()->roots()->with('activeChildren')->orderBy('name')->get();
        $districts = District::with('villages')->orderBy('name')->get();
        $selectedVillageName = $villageId ? Village::find($villageId)?->name : null;

        return view('search.index', compact(
            'providers',
            'recommendations',
            'categories',
            'districts',
            'q',
            'categoryId',
            'subcategoryId',
            'districtId',
            'villageId',
            'minPrice',
            'maxPrice',
            'minRating',
            'sort',
            'selectedVillageName'
        ));
    }
}
