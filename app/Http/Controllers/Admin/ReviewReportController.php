<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\ReviewReport;
use App\Services\RatingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReviewReportController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', '');

        $reports = ReviewReport::query()
            ->with(['review.provider', 'review.user', 'reporter', 'reviewer'])
            ->when(in_array($status, [
                ReviewReport::STATUS_PENDING,
                ReviewReport::STATUS_REVIEWED,
                ReviewReport::STATUS_RESOLVED,
                ReviewReport::STATUS_REJECTED,
            ], true), fn ($q) => $q->where('status', $status))
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END ASC")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.index', compact('reports', 'status'));
    }

    public function update(Request $request, ReviewReport $report, RatingService $ratingService): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,reviewed,resolved,rejected'],
            'admin_note' => ['required', 'string', 'min:5', 'max:1000'],
            'hide_review' => ['nullable', 'boolean'],
        ], [
            'admin_note.required' => 'Catatan peninjauan admin wajib diisi.',
        ]);

        DB::transaction(function () use ($report, $validated, $request, $ratingService) {
            $report->update([
                'status' => $validated['status'],
                'admin_note' => $validated['admin_note'],
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            if ($request->boolean('hide_review') && $report->review && $report->review->isVisible()) {
                $report->review->update([
                    'status' => Review::STATUS_HIDDEN,
                    'moderation_note' => $validated['admin_note'],
                    'moderated_by' => $request->user()->id,
                    'moderated_at' => now(),
                ]);

                $ratingService->recalculate($report->review->provider);
            }
        });

        return back()->with('success', 'Laporan ulasan berhasil diproses.');
    }
}
