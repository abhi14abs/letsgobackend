<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'category_id',
        'host_id',
        'date',
        'start_time',
        'end_time',
        'venue_name',
        'address',
        'city',
        'area',
        'latitude',
        'longitude',
        'estimated_budget',
        'min_participants',
        'max_participants',
        'current_participants',
        'is_public',
        'requires_approval',
        'status',
        'safety_notes',
        'cover_image',
        'tags',
        'itinerary',
    ];

    protected $casts = [
        'date' => 'date',
        'estimated_budget' => 'decimal:2',
        'is_public' => 'boolean',
        'requires_approval' => 'boolean',
        'tags' => 'array',
        'itinerary' => 'array',
        'min_participants' => 'integer',
        'max_participants' => 'integer',
        'current_participants' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function host()
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    public function participants()
    {
        return $this->hasMany(PlanParticipant::class);
    }

    public function approvedParticipants()
    {
        return $this->hasMany(PlanParticipant::class)->where('status', 'approved');
    }
}
