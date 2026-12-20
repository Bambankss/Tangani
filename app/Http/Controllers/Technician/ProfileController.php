<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use App\Models\Village;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $provider = $request->user()->provider()->with('village.district')->firstOrFail();
        $villages = Village::with('district')->orderBy('name')->get()->groupBy(fn ($v) => $v->district->name);
        $missingForPublish = $provider->canPublish();

        return view('technician.profile', compact('provider', 'villages', 'missingForPublish'));
    }

    public function update(Request $request, MediaService $mediaService): RedirectResponse
    {
        $provider = $request->user()->provider()->firstOrFail();

        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'business_address' => ['required', 'string', 'max:500'],
            'village_id' => ['required', 'exists:villages,id'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'operating_hours' => ['nullable', 'string', 'max:120'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:' . config('tangani.max_image_kb', 2048)],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('remove_photo') && $provider->photo_path) {
            $mediaService->delete($provider->photo_path);
            $provider->photo_path = null;
        }

        if ($request->hasFile('photo')) {
            if ($provider->photo_path) {
                $mediaService->delete($provider->photo_path);
            }
            $provider->photo_path = $mediaService->storeImage($request->file('photo'), 'providers/photos');
        }

        $provider->fill([
            'business_name' => $validated['business_name'],
            'description' => $validated['description'],
            'business_address' => $validated['business_address'],
            'village_id' => $validated['village_id'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'contact_phone' => $validated['contact_phone'],
            'whatsapp_number' => $validated['whatsapp_number'] ?? null,
            'operating_hours' => $validated['operating_hours'] ?? null,
        ]);

        if ($provider->isDirty('business_name')) {
            $provider->slug = Provider::generateUniqueSlug($validated['business_name'], $provider->id);
        }

        $provider->save();

        return back()->with('success', 'Profil usaha berhasil diperbarui.');
    }

    public function updateStatus(Request $request): RedirectResponse
    {
        $provider = $request->user()->provider()->firstOrFail();

        if ($provider->isSuspended()) {
            return back()->withErrors(['status' => 'Profil Anda sedang dinonaktifkan (suspended) oleh admin dan tidak dapat diubah.']);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:draft,published'],
        ]);

        if ($validated['status'] === Provider::STATUS_PUBLISHED) {
            $missing = $provider->canPublish();
            if (! empty($missing)) {
                return back()->withErrors([
                    'status' => 'Lengkapi informasi berikut sebelum mempublikasikan: ' . implode(', ', $missing) . '.',
                ]);
            }
        }

        $provider->update(['status' => $validated['status']]);

        $msg = $validated['status'] === Provider::STATUS_PUBLISHED
            ? 'Profil Anda sekarang dipublikasikan dan dapat ditemukan di pencarian TANGANI.'
            : 'Profil Anda disimpan sebagai draft dan disembunyikan dari pencarian publik.';

        return back()->with('success', $msg);
    }
}
