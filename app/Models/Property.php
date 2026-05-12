<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Property extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'owner_id',
        'title',
        'description',
        'address',
        'city',
        'price_per_month',
        'rooms',
        'beds',
        'bathrooms',
        'property_type',
        'amenities',
        'images',
        'is_available',
        'is_featured',
        'rating',
        'views_count',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'amenities' => 'array',
        'images' => 'array',
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
        'price_per_month' => 'decimal:2',
        'rating' => 'decimal:2',
        'views_count' => 'integer',
    ];

    /**
     * Get the owner of the property.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get the bookings for the property.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the reviews for the property.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the number of reviews.
     */
    public function getReviewsCountAttribute(): int
    {
        return $this->reviews()->count();
    }

    /**
     * Scope to filter available properties.
     */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    /**
     * Scope to filter featured properties.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope to filter by city.
     */
    public function scopeByCity(Builder $query, string $city): Builder
    {
        return $query->where('city', $city);
    }

    /**
     * Scope to filter by price range.
     */
    public function scopeByPriceRange(Builder $query, int|float|null $min = null, int|float|null $max = null): Builder

    {
        if ($min !== null && $max !== null) {
            return $query->whereBetween('price_per_month', [$min, $max]);
        }

        if ($min !== null) {
            return $query->where('price_per_month', '>=', $min);
        }

        if ($max !== null) {
            return $query->where('price_per_month', '<=', $max);
        }

        return $query;
    }

    /**
     * Get the first image URL.
     */
    public function getFirstImageAttribute(): string
    {
        if (!empty($this->images) && is_array($this->images)) {
            return asset('storage/' . $this->images[0]);
        }
        return asset('images/landing/featured-dorm.jpg');
    }

    /**
     * Increment the view count.
     */
    public function incrementViews(): void
    {
        $this->increment('views_count');
    }
}
