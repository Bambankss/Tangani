<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\RatingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', '');

        $reviews = Review::query()
            ->with(['provider', 'user', 'moderator'])
            ->withCount('reports')
            ->when(in_array($status, [Review::STATUS_VISIBLE, Review::STATUS_HIDDEN], true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', compact('reviews', 'status'));
    }

    public function moderate(Request $request, Review $review, RatingService $ratingService): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:visible,hidden'],
            'moderation_note' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'moderation_note.required' => 'Catatan moderasi wajib diisi sebagai dasar kebijakan.',
        ]);

        DB::transaction(function () use ($review, $validated, $request, $ratingService) {
            $review->update([
                'status' => $validated['status'],
                'moderation_note' => $validated['moderation_note'],
                'moderated_by' => $request->user()->id,
                'moderated_at' => now(),
            ]);

            $ratingService->recalculate($review->provider);
        });

        $msg = $validated['status'] === Review::STATUS_HIDDEN
            ? 'Ulasan disembunyikan dan rating rata-rata teknisi telah diperbarui.'
            : 'Ulasan dipulihkan dan rating rata-rata teknisi telah diperbarui.';

        return back()->with('success', $msg);
    }
}
