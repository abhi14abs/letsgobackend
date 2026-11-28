<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'category_id',
        'subcategory',
        'city',
        'area',
        'address',
        'latitude',
        'longitude',
        'cover_image',
        'images',
        'estimated_cost',
        'price_range',
        'rating',
        'review_count',
        'opening_hours',
        'website',
        'contact_phone',
        'contact_email',
        'tags',
        'facilities',
        'best_time_to_visit',
        'is_featured',
        'is_verified',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'images' => 'array',
        'opening_hours' => 'array',
        'tags' => 'array',
        'facilities' => 'array',
        'estimated_cost' => 'decimal:2',
        'rating' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }
}
