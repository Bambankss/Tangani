<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Provider;
use App\Models\Review;
use App\Models\ReviewReport;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::count(),
            'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'providers_published' => Provider::where('status', Provider::STATUS_PUBLISHED)->count(),
            'providers_suspended' => Provider::where('status', Provider::STATUS_SUSPENDED)->count(),
            'categories' => Category::count(),
            'reviews_visible' => Review::where('status', Review::STATUS_VISIBLE)->count(),
            'reviews_hidden' => Review::where('status', Review::STATUS_HIDDEN)->count(),
            'pending_reports' => ReviewReport::where('status', ReviewReport::STATUS_PENDING)->count(),
        ];

        $pendingReports = ReviewReport::with(['review.provider', 'review.user', 'reporter'])
            ->where('status', ReviewReport::STATUS_PENDING)
            ->latest()
            ->take(5)
            ->get();

        $recentProviders = Provider::with(['user', 'village.district'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingReports', 'recentProviders'));
    }
}
