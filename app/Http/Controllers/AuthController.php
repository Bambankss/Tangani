<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use App\Models\User;
use App\Models\Village;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
        }

        $user = Auth::user();
        if (! $user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun Anda sedang dinonaktifkan (suspended).']);
        }

        $request->session()->regenerate();

        return $this->redirectAfterLogin($user);
    }

    public function showRegisterCustomer(): View
    {
        return view('auth.register-customer');
    }

    public function registerCustomer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'role' => User::ROLE_CUSTOMER,
            'status' => User::STATUS_ACTIVE,
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.dashboard')->with('success', 'Akun pelanggan berhasil dibuat. Selamat datang di TANGANI!');
    }

    public function showRegisterTechnician(): View
    {
        $villages = Village::with('district')->orderBy('name')->get()->groupBy(fn ($v) => $v->district->name);

        return view('auth.register-technician', compact('villages'));
    }

    public function registerTechnician(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'business_name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'business_address' => ['required', 'string', 'max:500'],
            'village_id' => ['required', 'exists:villages,id'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'operating_hours' => ['nullable', 'string', 'max:120'],
            'publish_now' => ['nullable', 'boolean'],
        ]);

        $user = DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => strtolower($validated['email']),
                'phone' => $validated['phone'],
                'role' => User::ROLE_TECHNICIAN,
                'status' => User::STATUS_ACTIVE,
                'password' => Hash::make($validated['password']),
            ]);

            $provider = Provider::create([
                'user_id' => $user->id,
                'business_name' => $validated['business_name'],
                'slug' => Provider::generateUniqueSlug($validated['business_name']),
                'description' => $validated['description'],
                'business_address' => $validated['business_address'],
                'village_id' => $validated['village_id'],
                'contact_phone' => $validated['contact_phone'],
                'whatsapp_number' => $validated['whatsapp_number'] ?? $validated['contact_phone'],
                'operating_hours' => $validated['operating_hours'] ?? null,
                'status' => $request->boolean('publish_now', true)
                    ? Provider::STATUS_PUBLISHED
                    : Provider::STATUS_DRAFT,
            ]);

            // Default initial service area includes the technician's business village.
            $provider->serviceAreas()->syncWithoutDetaching([$validated['village_id']]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('technician.services.index')
            ->with('success', 'Profil teknisi berhasil dibuat! Silakan tambahkan layanan, harga, dan wilayah layanan Anda.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari akun.');
    }

    private function redirectAfterLogin(User $user): RedirectResponse
    {
        return match ($user->role) {
            User::ROLE_ADMIN => redirect()->intended(route('admin.dashboard')),
            User::ROLE_TECHNICIAN => redirect()->intended(route('technician.dashboard')),
            default => redirect()->intended(route('customer.dashboard')),
        };
    }
}
