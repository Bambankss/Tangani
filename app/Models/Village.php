<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['district_id', 'name', 'slug'])]
class Village extends Model
{
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function providersLocatedHere(): HasMany
    {
        return $this->hasMany(Provider::class, 'village_id');
    }

    public function servicingProviders(): BelongsToMany
    {
        return $this->belongsToMany(Provider::class, 'provider_service_areas');
    }

    public function getFullNameAttribute(): string
    {
        return $this->name . ($this->relationLoaded('district') && $this->district ? ', Kec. ' . $this->district->name : '');
    }
}
