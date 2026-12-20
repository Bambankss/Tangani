<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\District;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceAreaController extends Controller
{
    public function edit(Request $request): View
    {
        $provider = $request->user()->provider()->with('serviceAreas')->firstOrFail();
        $districts = District::with('villages')->orderBy('name')->get();
        $selectedIds = $provider->serviceAreas->pluck('id')->all();

        return view('technician.areas', compact('provider', 'districts', 'selectedIds'));
    }

    public function update(Request $request): RedirectResponse
    {
        $provider = $request->user()->provider()->firstOrFail();

        $validated = $request->validate([
            'village_ids' => ['required', 'array', 'min:1'],
            'village_ids.*' => ['integer', 'exists:villages,id'],
        ], [
            'village_ids.required' => 'Pilih minimal satu kelurahan wilayah layanan.',
        ]);

        $provider->serviceAreas()->sync($validated['village_ids']);

        return back()->with('success', 'Wilayah layanan berhasil diperbarui (' . count($validated['village_ids']) . ' kelurahan dipilih).');
    }
}
