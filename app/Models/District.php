<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug'])]
class District extends Model
{
    public function villages(): HasMany
    {
        return $this->hasMany(Village::class)->orderBy('name');
    }
}
