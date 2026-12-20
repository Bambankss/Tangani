<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ProviderService;
use App\Models\ServiceImage;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $provider = $request->user()->provider()->firstOrFail();
        $services = $provider->services()
            ->with(['category.parent', 'images'])
            ->latest()
            ->get();

        return view('technician.services.index', compact('provider', 'services'));
    }

    public function create(): View
    {
        $categories = Category::active()->roots()->with('activeChildren')->orderBy('name')->get();

        return view('technician.services.form', [
            'service' => new ProviderService(['price_type' => ProviderService::PRICE_FIXED, 'is_available' => true]),
            'categories' => $categories,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request, MediaService $mediaService): RedirectResponse
    {
        $provider = $request->user()->provider()->firstOrFail();
        $validated = $this->validateService($request);

        $service = $provider->services()->create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price_type' => $validated['price_type'],
            'price_min' => $validated['price_min'],
            'price_max' => $validated['price_type'] === ProviderService::PRICE_RANGE ? $validated['price_max'] : null,
            'price_unit' => $validated['price_unit'],
            'is_available' => $request->boolean('is_available', true),
        ]);

        $this->storeImages($request, $service, $mediaService);

        return redirect()->route('technician.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(ProviderService $service): View
    {
        Gate::authorize('manage', $service);

        $service->load('images');
        $categories = Category::active()->roots()->with('activeChildren')->orderBy('name')->get();

        return view('technician.services.form', [
            'service' => $service,
            'categories' => $categories,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, ProviderService $service, MediaService $mediaService): RedirectResponse
    {
        Gate::authorize('manage', $service);

        $validated = $this->validateService($request, $service);

        $service->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price_type' => $validated['price_type'],
            'price_min' => $validated['price_min'],
            'price_max' => $validated['price_type'] === ProviderService::PRICE_RANGE ? $validated['price_max'] : null,
            'price_unit' => $validated['price_unit'],
            'is_available' => $request->boolean('is_available'),
        ]);

        $this->storeImages($request, $service, $mediaService);

        return redirect()->route('technician.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function toggleAvailability(ProviderService $service): RedirectResponse
    {
        Gate::authorize('manage', $service);

        $service->update(['is_available' => ! $service->is_available]);

        return back()->with('success', $service->is_available
            ? 'Layanan diaktifkan kembali.'
            : 'Layanan dinonaktifkan dari profil publik.');
    }

    public function destroy(ProviderService $service, MediaService $mediaService): RedirectResponse
    {
        Gate::authorize('manage', $service);

        foreach ($service->images as $img) {
            $mediaService->delete($img->image_path);
        }

        $service->delete();

        return redirect()->route('technician.services.index')->with('success', 'Layanan berhasil dihapus.');
    }

    public function destroyImage(ProviderService $service, ServiceImage $image, MediaService $mediaService): RedirectResponse
    {
        Gate::authorize('manage', $service);
        abort_unless($image->provider_service_id === $service->id, 404);

        $mediaService->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Gambar layanan berhasil dihapus.');
    }

    private function validateService(Request $request, ?ProviderService $service = null): array
    {
        $maxImages = config('tangani.max_service_images', 3);
        $existingCount = $service ? $service->images()->count() : 0;
        $remaining = max(0, $maxImages - $existingCount);

        $rules = [
            'category_id' => ['required', Rule::exists('categories', 'id')->where('is_active', true)],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1500'],
            'price_type' => ['required', Rule::in(array_keys(config('tangani.price_types')))],
            'price_min' => ['required', 'integer', 'min:0'],
            'price_max' => ['nullable', 'required_if:price_type,range', 'integer', 'gte:price_min'],
            'price_unit' => ['required', Rule::in(array_keys(config('tangani.price_units')))],
            'is_available' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', 'max:' . $remaining],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:' . config('tangani.max_image_kb', 2048)],
        ];

        $messages = [
            'images.max' => "Maksimal {$maxImages} gambar per layanan (sisa slot: {$remaining}).",
            'price_max.required_if' => 'Harga maksimum wajib diisi untuk tipe Rentang Harga.',
            'price_max.gte' => 'Harga maksimum harus lebih besar atau sama dengan harga minimum.',
        ];

        return $request->validate($rules, $messages);
    }

    private function storeImages(Request $request, ProviderService $service, MediaService $mediaService): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $maxImages = config('tangani.max_service_images', 3);
        $currentCount = $service->images()->count();

        foreach ($request->file('images') as $index => $file) {
            if ($currentCount >= $maxImages) {
                break;
            }
            $path = $mediaService->storeImage($file, 'providers/services');
            $service->images()->create([
                'image_path' => $path,
                'sort_order' => $currentCount + $index,
            ]);
            $currentCount++;
        }
    }
}
