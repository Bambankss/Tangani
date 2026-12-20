<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'user_id',
    'business_name',
    'slug',
    'description',
    'photo_path',
    'business_address',
    'village_id',
    'latitude',
    'longitude',
    'contact_phone',
    'whatsapp_number',
    'operating_hours',
    'status',
    'rating_avg',
    'rating_count',
])]
class Provider extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_SUSPENDED = 'suspended';

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'rating_avg' => 'decimal:2',
            'rating_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(ProviderService::class);
    }

    public function availableServices(): HasMany
    {
        return $this->services()->where('is_available', true);
    }

    public function serviceAreas(): BelongsToMany
    {
        return $this->belongsToMany(Village::class, 'provider_service_areas')->withTimestamps();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function visibleReviews(): HasMany
    {
        return $this->reviews()->where('status', Review::STATUS_VISIBLE);
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query
            ->where('providers.status', self::STATUS_PUBLISHED)
            ->whereHas('user', fn (Builder $u) => $u->where('status', User::STATUS_ACTIVE));
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function isSuspended(): bool
    {
        return $this->status === self::STATUS_SUSPENDED;
    }

    public function isPubliclyVisible(): bool
    {
        return $this->isPublished() && $this->user && $this->user->isActive();
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        if (Str::startsWith($this->photo_path, ['http://', 'https://'])) {
            return $this->photo_path;
        }

        return Storage::disk(config('tangani.media_disk', 'public'))->url($this->photo_path);
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        if (! $this->whatsapp_number) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->whatsapp_number);
        if (! $digits) {
            return null;
        }

        if (Str::startsWith($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (! Str::startsWith($digits, '62')) {
            $digits = '62' . $digits;
        }

        $text = rawurlencode("Halo {$this->business_name}, saya menemukan profil Anda di TANGANI dan ingin menanyakan layanan yang tersedia.");

        return "https://wa.me/{$digits}?text={$text}";
    }

    public function getStartingPriceAttribute(): ?int
    {
        if ($this->relationLoaded('availableServices')) {
            return $this->availableServices->min('price_min');
        }

        return $this->availableServices()->min('price_min');
    }

    public function canPublish(): array
    {
        $missing = [];
        if (blank($this->business_name)) {
            $missing[] = 'Nama usaha/teknisi';
        }
        if (blank($this->description)) {
            $missing[] = 'Deskripsi profil';
        }
        if (blank($this->business_address)) {
            $missing[] = 'Alamat usaha';
        }
        if (! $this->village_id) {
            $missing[] = 'Kelurahan lokasi usaha';
        }
        if (blank($this->contact_phone)) {
            $missing[] = 'Nomor telepon kontak';
        }

        return $missing;
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'teknisi';
        $slug = $base;
        $counter = 1;

        while (static::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $counter++;
            $slug = "{$base}-{$counter}";
        }

        return $slug;
    }
}
