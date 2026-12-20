<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\ReviewReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReviewReportController extends Controller
{
    public function create(Review $review): View
    {
        Gate::authorize('report', $review);

        $review->load(['provider', 'user']);

        return view('reviews.report', compact('review'));
    }

    public function store(Request $request, Review $review): RedirectResponse
    {
        Gate::authorize('report', $review);

        $alreadyPending = ReviewReport::query()
            ->where('review_id', $review->id)
            ->where('reporter_id', $request->user()->id)
            ->where('status', ReviewReport::STATUS_PENDING)
            ->exists();

        if ($alreadyPending) {
            return redirect()
                ->route('providers.show', $review->provider->slug)
                ->withErrors(['report' => 'Anda sudah memiliki laporan yang masih menunggu peninjauan untuk ulasan ini.']);
        }

        $validated = $request->validate([
            'reason_category' => ['required', Rule::in(array_keys(config('tangani.report_reasons')))],
            'reason_detail' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        ReviewReport::create([
            'review_id' => $review->id,
            'reporter_id' => $request->user()->id,
            'reason_category' => $validated['reason_category'],
            'reason_detail' => $validated['reason_detail'],
            'status' => ReviewReport::STATUS_PENDING,
        ]);

        $redirectRoute = $request->user()->isTechnician()
            ? route('technician.reviews.index')
            : route('providers.show', $review->provider->slug);

        return redirect($redirectRoute)->with('success', 'Laporan ulasan telah dikirim dan akan ditinjau oleh admin.');
    }
}
