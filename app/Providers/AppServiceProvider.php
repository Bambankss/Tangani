<?php

namespace App\Providers;

use App\Models\ReviewReport;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('layouts.app', function ($view) {
            $user = Auth::user();
            $navPendingReports = 0;
            $navProviderStatus = null;

            if ($user) {
                if ($user->isAdmin()) {
                    $navPendingReports = ReviewReport::where('status', ReviewReport::STATUS_PENDING)->count();
                } elseif ($user->isTechnician()) {
                    $navProviderStatus = $user->provider()->value('status');
                }
            }

            $view->with([
                'navPendingReports' => $navPendingReports,
                'navProviderStatus' => $navProviderStatus,
            ]);
        });

        View::composer('technician.partials.stepper', function ($view) {
            $provider = Auth::user()?->provider;
            if (! $provider) {
                $view->with('techProgress', null);
                return;
            }

            $profileComplete = empty($provider->canPublish());
            $servicesCount = $provider->services()->where('is_available', true)->count();
            $areasCount = $provider->serviceAreas()->count();

            $view->with('techProgress', [
                'provider' => $provider,
                'profile_complete' => $profileComplete,
                'services_count' => $servicesCount,
                'areas_count' => $areasCount,
                'ready_score' => ($profileComplete ? 1 : 0) + ($servicesCount > 0 ? 1 : 0) + ($areasCount > 0 ? 1 : 0),
            ]);
        });

        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(10)->by($request->ip() . '|' . strtolower((string) $request->input('email'))),
        ]);

        RateLimiter::for('register', fn (Request $request) => [
            Limit::perMinute(5)->by($request->ip()),
        ]);

        RateLimiter::for('password-reset', fn (Request $request) => [
            Limit::perMinute(5)->by($request->ip()),
        ]);

        RateLimiter::for('reviews', fn (Request $request) => [
            Limit::perMinute(10)->by($request->user()?->id ?: $request->ip()),
        ]);

        RateLimiter::for('reports', fn (Request $request) => [
            Limit::perMinute(10)->by($request->user()?->id ?: $request->ip()),
        ]);
    }
}
