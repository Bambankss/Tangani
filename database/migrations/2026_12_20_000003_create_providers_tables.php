<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('providers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('business_name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('photo_path')->nullable();
            $table->text('business_address')->nullable();
            $table->foreignId('village_id')->nullable()->constrained('villages')->restrictOnDelete();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('contact_phone', 30)->nullable();
            $table->string('whatsapp_number', 30)->nullable();
            $table->string('operating_hours')->nullable();
            $table->string('status', 20)->default('draft');
            $table->decimal('rating_avg', 3, 2)->default(0.00);
            $table->unsignedInteger('rating_count')->default(0);
            $table->timestamps();

            $table->index(['status', 'rating_avg']);
            $table->index('village_id');
        });

        Schema::create('provider_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('providers')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('price_type', 20)->default('fixed');
            $table->unsignedBigInteger('price_min');
            $table->unsignedBigInteger('price_max')->nullable();
            $table->string('price_unit', 40)->default('per kunjungan');
            $table->boolean('is_available')->default(true);
            $table->timestamps();

            $table->index(['provider_id', 'is_available']);
            $table->index(['category_id', 'is_available']);
            $table->index('price_min');
        });

        if (in_array(DB::getDriverName(), ['pgsql', 'mysql'], true)) {
            DB::statement('ALTER TABLE provider_services ADD CONSTRAINT chk_service_price_min CHECK (price_min >= 0)');
            DB::statement('ALTER TABLE provider_services ADD CONSTRAINT chk_service_price_max CHECK (price_max IS NULL OR price_max >= price_min)');
        }

        Schema::create('service_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_service_id')->constrained('provider_services')->cascadeOnDelete();
            $table->string('image_path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('provider_service_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('providers')->cascadeOnDelete();
            $table->foreignId('village_id')->constrained('villages')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['provider_id', 'village_id']);
            $table->index('village_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provider_service_areas');
        Schema::dropIfExists('service_images');
        Schema::dropIfExists('provider_services');
        Schema::dropIfExists('providers');
    }
};
