<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\District;
use App\Models\Provider;
use App\Models\Review;
use App\Models\ReviewReport;
use App\Models\User;
use App\Models\Village;
use App\Services\RecommendationService;
use Database\Seeders\CategorySeeder;
use Database\Seeders\LocationSeeder;
use Database\Seeders\UserAndProviderSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TanganiMvpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            LocationSeeder::class,
            CategorySeeder::class,
            UserAndProviderSeeder::class,
        ]);
    }

    public function test_public_pages_render_successfully(): void
    {
        $provider = Provider::firstOrFail();

        $this->get('/')->assertOk()->assertSee('TANGANI');
        $this->get('/kategori')->assertOk()->assertSee('Elektronik');
        $this->get('/cari')->assertOk()->assertSee($provider->business_name);
        $this->get('/teknisi/' . $provider->slug)->assertOk()->assertSee($provider->business_name);
        $this->get('/ketentuan-layanan')->assertOk();
        $this->get('/kebijakan-privasi')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/daftar/pelanggan')->assertOk();
        $this->get('/daftar/teknisi')->assertOk();
        $this->get('/lupa-password')->assertOk();
    }

    public function test_bengkulu_location_seeder_has_official_counts(): void
    {
        $this->assertSame(9, District::count());
        $this->assertSame(67, Village::count());
    }

    public function test_search_filters_and_recommendation_work_with_cold_start(): void
    {
        $acSub = Category::where('name', 'Servis AC')->firstOrFail();
        $village = Village::where('name', 'Lingkar Barat')->firstOrFail();

        $this->get('/cari?category_id=' . $acSub->parent_id . '&subcategory_id=' . $acSub->id . '&village_id=' . $village->id)
            ->assertOk()
            ->assertSee('Sejuk Rafflesia AC')
            ->assertSee('Rekomendasi untuk Anda');

        // Cold-start technician (0 reviews) must still appear in search and recommendation
        $newTech = Provider::where('business_name', 'Bersih Rapi Bengkulu')->firstOrFail();
        $this->assertSame(0, $newTech->rating_count);

        $recService = app(RecommendationService::class);
        $cleanCat = Category::where('name', 'Bersih Rumah & Kos')->firstOrFail();
        $recs = $recService->recommend([
            'category_id' => $cleanCat->parent_id,
            'subcategory_id' => $cleanCat->id,
        ]);

        $this->assertTrue($recs->contains('id', $newTech->id));
        $scored = $recs->firstWhere('id', $newTech->id);
        $this->assertGreaterThan(50, $scored->recommendation_score);

        // Cross-type price filter: starting_from 250k should still match min_price 200k..max_price 400k
        $this->get('/cari?min_price=200000&max_price=400000')
            ->assertOk()
            ->assertSee('Sejuk Rafflesia AC');

        // Unified hero search bar location param (village & district)
        $this->get('/cari?location=village:' . $village->id)
            ->assertOk()
            ->assertSee('Sejuk Rafflesia AC');

        $this->get('/cari?location=district:' . $village->district_id)
            ->assertOk()
            ->assertSee('Sejuk Rafflesia AC');
    }

    public function test_customer_review_crud_and_rating_recalculation(): void
    {
        $customer = User::where('email', 'budi@tangani.id')->firstOrFail();
        $provider = Provider::where('business_name', 'Bersih Rapi Bengkulu')->firstOrFail();

        $this->actingAs($customer)
            ->post(route('reviews.store', $provider), [
                'rating' => 5,
                'comment' => 'Sangat bersih dan rapi pengerjaannya!',
            ])
            ->assertRedirect(route('providers.show', $provider->slug));

        $provider->refresh();
        $this->assertSame(1, $provider->rating_count);
        $this->assertEquals(5.00, (float) $provider->rating_avg);

        $review = Review::where('provider_id', $provider->id)->where('user_id', $customer->id)->firstOrFail();

        // Duplicate review rejected
        $this->actingAs($customer)
            ->post(route('reviews.store', $provider), [
                'rating' => 4,
                'comment' => 'Mencoba kirim ulasan kedua kali.',
            ])
            ->assertSessionHasErrors('review');

        // Edit review recalculates average
        $this->actingAs($customer)
            ->put(route('reviews.update', $review), [
                'rating' => 4,
                'comment' => 'Diperbarui: sangat bagus dan tepat waktu.',
            ])
            ->assertSessionHasNoErrors();

        $provider->refresh();
        $this->assertEquals(4.00, (float) $provider->rating_avg);

        // Delete review recalculates to 0
        $this->actingAs($customer)
            ->delete(route('reviews.destroy', $review))
            ->assertSessionHasNoErrors();

        $provider->refresh();
        $this->assertSame(0, $provider->rating_count);
        $this->assertEquals(0.00, (float) $provider->rating_avg);
    }

    public function test_technician_cannot_review_but_can_report_without_duplicates(): void
    {
        $techUser = User::where('email', 'hendra.ac@tangani.id')->firstOrFail();
        $otherProvider = Provider::where('business_name', 'Terang Jaya Listrik')->firstOrFail();

        // Technician blocked from writing review (403)
        $this->actingAs($techUser)
            ->post(route('reviews.store', $otherProvider), [
                'rating' => 5,
                'comment' => 'Tidak seharusnya bisa.',
            ])
            ->assertForbidden();

        // Technician CAN report a visible review on own profile
        $ownReview = $techUser->provider->visibleReviews()->firstOrFail();

        $this->actingAs($techUser)
            ->post(route('reviews.report.store', $ownReview), [
                'reason_category' => 'spam',
                'reason_detail' => 'Terindikasi komentar promosi yang tidak relevan.',
            ])
            ->assertRedirect(route('technician.reviews.index'));

        // Duplicate pending report rejected
        $this->actingAs($techUser)
            ->post(route('reviews.report.store', $ownReview), [
                'reason_category' => 'spam',
                'reason_detail' => 'Laporan ulang saat masih pending.',
            ])
            ->assertSessionHasErrors('report');
    }

    public function test_admin_moderation_excludes_hidden_review_from_rating(): void
    {
        $admin = User::where('email', 'admin@tangani.id')->firstOrFail();
        $provider = Provider::where('business_name', 'Bengkel Dingin Bengkulu')->firstOrFail();

        // Seeded reviews: 5 and 3 -> avg 4.0, count 2
        $this->assertSame(2, $provider->rating_count);
        $this->assertEquals(4.00, (float) $provider->rating_avg);

        $threeStarReview = $provider->reviews()->where('rating', 3)->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.reviews.moderate', $threeStarReview), [
                'status' => Review::STATUS_HIDDEN,
                'moderation_note' => 'Melanggar aturan konten setelah verifikasi laporan.',
            ])
            ->assertSessionHasNoErrors();

        $provider->refresh();
        $this->assertSame(1, $provider->rating_count);
        $this->assertEquals(5.00, (float) $provider->rating_avg);
    }

    public function test_role_access_control_and_category_delete_restriction(): void
    {
        $customer = User::where('email', 'budi@tangani.id')->firstOrFail();
        $admin = User::where('email', 'admin@tangani.id')->firstOrFail();

        // Customer blocked from admin & technician panels
        $this->actingAs($customer)->get('/admin')->assertForbidden();
        $this->actingAs($customer)->get('/dashboard-teknisi')->assertForbidden();

        // Admin blocked from deleting category in use
        $usedCategory = Category::where('name', 'Servis AC')->firstOrFail();
        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $usedCategory))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('categories', ['id' => $usedCategory->id]);

        // Suspended provider hidden from public search & detail (admin can still preview)
        $provider = Provider::where('business_name', 'Sejuk Rafflesia AC')->firstOrFail();
        $provider->update(['status' => Provider::STATUS_SUSPENDED]);

        $this->actingAs($admin)->get('/teknisi/' . $provider->slug)->assertOk()->assertSee('Mode Pratinjau');

        auth()->logout();
        $this->get('/cari')->assertOk()->assertDontSee('Sejuk Rafflesia AC');
        $this->get('/teknisi/' . $provider->slug)->assertNotFound();
    }

    public function test_suspended_user_cannot_access_authenticated_routes(): void
    {
        $customer = User::where('email', 'siti@tangani.id')->firstOrFail();
        $customer->update(['status' => User::STATUS_SUSPENDED]);

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_can_view_all_management_pages(): void
    {
        $admin = User::where('email', 'admin@tangani.id')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.providers.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reviews.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk();
    }

    public function test_technician_can_view_all_panel_pages(): void
    {
        $tech = User::where('email', 'hendra.ac@tangani.id')->firstOrFail();

        $this->actingAs($tech)->get(route('technician.dashboard'))->assertOk();
        $this->actingAs($tech)->get(route('technician.profile.edit'))->assertOk();
        $this->actingAs($tech)->get(route('technician.services.index'))->assertOk();
        $this->actingAs($tech)->get(route('technician.services.create'))->assertOk();
        $this->actingAs($tech)->get(route('technician.areas.edit'))->assertOk();
        $this->actingAs($tech)->get(route('technician.reviews.index'))->assertOk();
    }

    public function test_customer_can_view_all_panel_pages(): void
    {
        $customer = User::where('email', 'budi@tangani.id')->firstOrFail();

        $this->actingAs($customer)->get(route('customer.dashboard'))->assertOk();
        $this->actingAs($customer)->get(route('customer.profile.edit'))->assertOk();
        $this->actingAs($customer)->get(route('customer.reviews.index'))->assertOk();
    }

    public function test_technician_registration_publishes_without_admin_approval(): void
    {
        $village = Village::where('name', 'Panorama')->firstOrFail();

        $this->post('/daftar/teknisi', [
            'name' => 'Test Teknisi',
            'email' => 'testtech@tangani.id',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'business_name' => 'Panorama Servis Mandiri',
            'description' => 'Jasa perbaikan elektronik panggilan area Panorama.',
            'business_address' => 'Jl. Panorama No. 1',
            'village_id' => $village->id,
            'contact_phone' => '081234567890',
            'publish_now' => '1',
        ])->assertRedirect(route('technician.services.index'));

        $this->assertDatabaseHas('providers', [
            'business_name' => 'Panorama Servis Mandiri',
            'status' => Provider::STATUS_PUBLISHED,
        ]);

        // Reset auth to guest and check it appears publicly right away
        auth()->logout();
        $this->get('/cari?q=Panorama')->assertOk()->assertSee('Panorama Servis Mandiri');
    }

    public function test_report_resolution_with_hide_review_option(): void
    {
        $admin = User::where('email', 'admin@tangani.id')->firstOrFail();
        $report = ReviewReport::where('status', ReviewReport::STATUS_PENDING)->firstOrFail();
        $provider = $report->review->provider;

        $this->actingAs($admin)
            ->patch(route('admin.reports.update', $report), [
                'status' => ReviewReport::STATUS_RESOLVED,
                'admin_note' => 'Laporan diterima dan ulasan disembunyikan.',
                'hide_review' => '1',
            ])
            ->assertSessionHasNoErrors();

        $report->refresh();
        $provider->refresh();
        $this->assertSame(ReviewReport::STATUS_RESOLVED, $report->status);
        $this->assertSame(Review::STATUS_HIDDEN, $report->review->fresh()->status);
        $this->assertSame(1, $provider->rating_count);
    }
}
