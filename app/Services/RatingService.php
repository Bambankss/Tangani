<?php

namespace App\Services;

use App\Models\Provider;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class RatingService
{
    /**
     * Recalculate provider's rating_avg and rating_count strictly from visible reviews.
     */
    public function recalculate(Provider $provider): Provider
    {
        return DB::transaction(function () use ($provider) {
            $stats = Review::query()
                ->where('provider_id', $provider->id)
                ->where('status', Review::STATUS_VISIBLE)
                ->selectRaw('COUNT(*) as total_count, COALESCE(AVG(rating), 0) as average_rating')
                ->first();

            $count = (int) ($stats->total_count ?? 0);
            $avg = $count > 0 ? round((float) $stats->average_rating, 2) : 0.00;

            $provider->forceFill([
                'rating_count' => $count,
                'rating_avg' => $avg,
            ])->save();

            return $provider;
        });
    }
}
