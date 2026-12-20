<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\ReviewReport;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $provider = $request->user()->provider()->firstOrFail();
        $reviews = $provider->reviews()
            ->with(['user', 'reports' => fn ($q) => $q->where('reporter_id', $request->user()->id)->latest()])
            ->latest()
            ->paginate(10);

        $pendingReportedIds = ReviewReport::query()
            ->where('reporter_id', $request->user()->id)
            ->where('status', ReviewReport::STATUS_PENDING)
            ->whereIn('review_id', $reviews->pluck('id'))
            ->pluck('review_id')
            ->all();

        return view('technician.reviews', compact('provider', 'reviews', 'pendingReportedIds'));
    }
}
