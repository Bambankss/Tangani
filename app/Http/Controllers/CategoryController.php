<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->active()
            ->roots()
            ->with(['activeChildren' => function ($q) {
                $q->withCount([
                    'services as providers_count' => fn ($sq) => $sq
                        ->where('is_available', true)
                        ->whereHas('provider', fn ($pq) => $pq->publiclyVisible()),
                ]);
            }])
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }
}
