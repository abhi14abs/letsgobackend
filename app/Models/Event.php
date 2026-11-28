<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'category_id',
        'organizer_name',
        'organizer_verified',
        'venue_name',
        'address',
        'city',
        'area',
        'latitude',
        'longitude',
        'start_datetime',
        'end_datetime',
        'ticket_price',
        'is_free',
        'booking_url',
        'cover_image',
        'images',
        'max_attendees',
        'current_attendees',
        'tags',
        'status',
        'is_featured',
        'cancellation_policy',
        'created_by',
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'ticket_price' => 'decimal:2',
        'is_free' => 'boolean',
        'organizer_verified' => 'boolean',
        'is_featured' => 'boolean',
        'images' => 'array',
        'tags' => 'array',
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
