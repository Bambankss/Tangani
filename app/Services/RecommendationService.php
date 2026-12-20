<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Provider;
use App\Models\ProviderService;
use Illuminate\Support\Collection;

class RecommendationService
{
    /**
     * FR-09 Rule-Based Recommendation (Total 100 points):
     * - Subcategory match: 30
     * - Category match:    20 (matched subcategory automatically satisfies parent category)
     * - Area match:        25 exact village, 15 same district
     * - Price fit:         10 matches filter OR <= category median; 5 if <= 1.5x median
     * - Rating:            (rating_avg / 5) * 10, or neutral 6.0 if rating_count == 0
     * - Review count:      min(rating_count / 10, 1) * 5
     *
     * Tie-breaker: effective rating DESC -> rating_count DESC -> updated_at DESC
     *
     * @param  array{
     *     category_id?: int|null,
     *     subcategory_id?: int|null,
     *     district_id?: int|null,
     *     village_id?: int|null,
     *     min_price?: int|null,
     *     max_price?: int|null,
     *     exclude_provider_id?: int|null,
     * }  $criteria
     */
    public function recommend(array $criteria, int $limit = 5): Collection
    {
        $categoryId = isset($criteria['category_id']) ? (int) $criteria['category_id'] : null;
        $subcategoryId = isset($criteria['subcategory_id']) ? (int) $criteria['subcategory_id'] : null;
        $districtId = isset($criteria['district_id']) ? (int) $criteria['district_id'] : null;
        $villageId = isset($criteria['village_id']) ? (int) $criteria['village_id'] : null;
        $minPrice = isset($criteria['min_price']) && $criteria['min_price'] !== '' ? (int) $criteria['min_price'] : null;
        $maxPrice = isset($criteria['max_price']) && $criteria['max_price'] !== '' ? (int) $criteria['max_price'] : null;
        $excludeId = isset($criteria['exclude_provider_id']) ? (int) $criteria['exclude_provider_id'] : null;

        // Require at least category, subcategory, district, or village context to avoid irrelevant recommendations.
        if (! $categoryId && ! $subcategoryId && ! $districtId && ! $villageId) {
            return collect();
        }

        // Resolve parent category ID if subcategory is provided.
        $targetParentIds = [];
        if ($categoryId) {
            $targetParentIds[] = $categoryId;
        }
        if ($subcategoryId) {
            $sub = Category::find($subcategoryId);
            if ($sub && $sub->parent_id) {
                $targetParentIds[] = (int) $sub->parent_id;
            }
        }
        $targetParentIds = array_values(array_unique($targetParentIds));

        // Compute median price_min for target category/subcategory when user does not specify a price filter.
        $medianPrice = null;
        if ($minPrice === null && $maxPrice === null) {
            $relevantCategoryIds = $this->resolveCategoryIds($subcategoryId, $targetParentIds);
            $prices = ProviderService::query()
                ->where('is_available', true)
                ->whereHas('provider', fn ($q) => $q->publiclyVisible())
                ->when(! empty($relevantCategoryIds), fn ($q) => $q->whereIn('category_id', $relevantCategoryIds))
                ->orderBy('price_min')
                ->pluck('price_min')
                ->all();

            if (! empty($prices)) {
                $count = count($prices);
                $mid = intdiv($count, 2);
                $medianPrice = $count % 2 === 0
                    ? (int) round(($prices[$mid - 1] + $prices[$mid]) / 2)
                    : (int) $prices[$mid];
            }
        }

        $candidates = Provider::query()
            ->publiclyVisible()
            ->when($excludeId, fn ($q) => $q->where('providers.id', '!=', $excludeId))
            ->with([
                'user',
                'village.district',
                'serviceAreas.district',
                'availableServices.category.parent',
            ])
            ->get();

        $scored = $candidates->map(function (Provider $provider) use (
            $subcategoryId,
            $targetParentIds,
            $districtId,
            $villageId,
            $minPrice,
            $maxPrice,
            $medianPrice
        ) {
            $score = 0.0;
            $hasCategoryMatch = false;
            $hasSubcategoryMatch = false;
            $hasAreaMatch = false;

            $services = $provider->availableServices;
            $relevantServices = $services;

            // 1. Subcategory (30) & Category (20)
            if ($subcategoryId) {
                $subMatches = $services->where('category_id', $subcategoryId);
                if ($subMatches->isNotEmpty()) {
                    $score += 30;
                    $hasSubcategoryMatch = true;
                    $relevantServices = $subMatches;
                }
            }

            if (! empty($targetParentIds)) {
                $catMatches = $services->filter(function (ProviderService $service) use ($targetParentIds) {
                    $cat = $service->category;
                    if (! $cat) {
                        return false;
                    }

                    return in_array((int) $cat->id, $targetParentIds, true)
                        || ($cat->parent_id && in_array((int) $cat->parent_id, $targetParentIds, true));
                });

                if ($catMatches->isNotEmpty() || $hasSubcategoryMatch) {
                    $score += 20;
                    $hasCategoryMatch = true;
                    if (! $hasSubcategoryMatch) {
                        $relevantServices = $catMatches;
                    }
                }
            }

            // 2. Service Area match (25 village, 15 district)
            if ($villageId) {
                $exactVillage = $provider->serviceAreas->contains('id', $villageId);
                if ($exactVillage) {
                    $score += 25;
                    $hasAreaMatch = true;
                } else {
                    $targetDistrict = $districtId;
                    if (! $targetDistrict) {
                        $sameVillageDistrict = $provider->serviceAreas->firstWhere('id', $villageId)?->district_id;
                        $targetDistrict = $sameVillageDistrict;
                    }
                    if ($targetDistrict && $provider->serviceAreas->contains('district_id', $targetDistrict)) {
                        $score += 15;
                        $hasAreaMatch = true;
                    }
                }
            } elseif ($districtId) {
                if ($provider->serviceAreas->contains('district_id', $districtId)) {
                    $score += 15;
                    $hasAreaMatch = true;
                }
            }

            // Exclude completely irrelevant providers (neither category/subcategory nor area matches).
            if (! $hasSubcategoryMatch && ! $hasCategoryMatch && ! $hasAreaMatch) {
                return null;
            }

            // 3. Price fit (10)
            if ($relevantServices->isNotEmpty()) {
                if ($minPrice !== null || $maxPrice !== null) {
                    $matchesFilter = $relevantServices->contains(function (ProviderService $svc) use ($minPrice, $maxPrice) {
                        $effMin = $svc->price_min;
                        $effMax = $svc->price_type === ProviderService::PRICE_STARTING_FROM
                            ? null
                            : ($svc->price_type === ProviderService::PRICE_RANGE ? $svc->price_max : $svc->price_min);

                        if ($maxPrice !== null && $effMin > $maxPrice) {
                            return false;
                        }
                        if ($minPrice !== null && $effMax !== null && $effMax < $minPrice) {
                            return false;
                        }

                        return true;
                    });
                    if ($matchesFilter) {
                        $score += 10;
                    }
                } elseif ($medianPrice !== null && $medianPrice > 0) {
                    $minServicePrice = $relevantServices->min('price_min');
                    if ($minServicePrice <= $medianPrice) {
                        $score += 10;
                    } elseif ($minServicePrice <= ($medianPrice * 1.5)) {
                        $score += 5;
                    }
                }
            }

            // 4. Rating (10) — neutral 6.0 for cold-start providers (rating_count == 0)
            $ratingScore = $provider->rating_count > 0
                ? ((float) $provider->rating_avg / 5.0) * 10.0
                : 6.0;
            $score += $ratingScore;

            // 5. Review count (5)
            $score += min($provider->rating_count / 10.0, 1.0) * 5.0;

            $provider->setAttribute('recommendation_score', round($score, 1));
            $provider->setAttribute(
                'effective_rating',
                $provider->rating_count > 0 ? (float) $provider->rating_avg : 3.0
            );

            return $provider;
        })->filter();

        return $scored
            ->sort(function (Provider $a, Provider $b) {
                $scoreCmp = $b->recommendation_score <=> $a->recommendation_score;
                if ($scoreCmp !== 0) {
                    return $scoreCmp;
                }

                $ratingCmp = $b->effective_rating <=> $a->effective_rating;
                if ($ratingCmp !== 0) {
                    return $ratingCmp;
                }

                $countCmp = $b->rating_count <=> $a->rating_count;
                if ($countCmp !== 0) {
                    return $countCmp;
                }

                return ($b->updated_at?->timestamp ?? 0) <=> ($a->updated_at?->timestamp ?? 0);
            })
            ->take($limit)
            ->values();
    }

    public function similarTo(Provider $provider, int $limit = 5): Collection
    {
        $firstServiceCat = $provider->availableServices()->with('category')->first()?->category;
        $parentId = $firstServiceCat?->parent_id ?: $firstServiceCat?->id;
        $subId = $firstServiceCat?->parent_id ? $firstServiceCat->id : null;
        $village = $provider->serviceAreas()->first();

        return $this->recommend([
            'category_id' => $parentId,
            'subcategory_id' => $subId,
            'district_id' => $village?->district_id,
            'village_id' => $village?->id,
            'exclude_provider_id' => $provider->id,
        ], $limit);
    }

    private function resolveCategoryIds(?int $subcategoryId, array $parentIds): array
    {
        if ($subcategoryId) {
            return [$subcategoryId];
        }

        if (empty($parentIds)) {
            return [];
        }

        $childIds = Category::query()->whereIn('parent_id', $parentIds)->pluck('id')->all();

        return array_values(array_unique(array_merge($parentIds, $childIds)));
    }
}
