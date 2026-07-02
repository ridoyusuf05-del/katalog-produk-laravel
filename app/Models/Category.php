<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;

class Category extends Model
{
    protected $fillable = ['name'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    protected function createdAt(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $value
                ? Carbon::parse($value)->timezone(config('app.timezone'))->toDateTimeString()
                : null,
        );
    }

    protected function updatedAt(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $value
                ? Carbon::parse($value)->timezone(config('app.timezone'))->toDateTimeString()
                : null,
        );
    }
}