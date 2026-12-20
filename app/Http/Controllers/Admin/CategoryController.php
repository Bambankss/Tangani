<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->roots()
            ->withCount('services')
            ->with(['children' => fn ($q) => $q->withCount('services')])
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'parent_id' => ['nullable', Rule::exists('categories', 'id')->whereNull('parent_id')],
            'icon' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'parent_id.exists' => 'Subkategori hanya boleh mengacu ke kategori induk (maksimal 2 level).',
        ]);

        $slug = $this->uniqueSlug($validated['name']);

        Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'parent_id' => $validated['parent_id'] ?? null,
            'icon' => $validated['icon'] ?? 'bi-tools',
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'parent_id' => [
                'nullable',
                Rule::exists('categories', 'id')->whereNull('parent_id')->whereNot('id', $category->id),
            ],
            'icon' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // Prevent converting a parent that already has children into a subcategory (2-level cap).
        if (! empty($validated['parent_id']) && $category->children()->exists()) {
            return back()->withErrors(['category' => 'Kategori yang sudah memiliki subkategori tidak dapat dijadikan subkategori.']);
        }

        $category->update([
            'name' => $validated['name'],
            'slug' => $category->name !== $validated['name'] ? $this->uniqueSlug($validated['name'], $category->id) : $category->slug,
            'parent_id' => $validated['parent_id'] ?? null,
            'icon' => $validated['icon'] ?? $category->icon,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function toggleActive(Category $category): RedirectResponse
    {
        $category->update(['is_active' => ! $category->is_active]);

        return back()->with('success', $category->is_active
            ? "Kategori {$category->name} diaktifkan."
            : "Kategori {$category->name} dinonaktifkan.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return back()->withErrors([
                'category' => "Kategori \"{$category->name}\" tidak dapat dihapus karena masih memiliki subkategori. Silakan nonaktifkan saja.",
            ]);
        }

        if ($category->services()->exists()) {
            return back()->withErrors([
                'category' => "Kategori \"{$category->name}\" tidak dapat dihapus karena masih digunakan oleh layanan teknisi. Silakan nonaktifkan saja.",
            ]);
        }

        $category->delete();

        return back()->with('success', "Kategori \"{$category->name}\" berhasil dihapus.");
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $counter = 1;

        while (Category::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $counter++;
            $slug = "{$base}-{$counter}";
        }

        return $slug;
    }
}
