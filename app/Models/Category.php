<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'color',
        'description',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    public function places()
    {
        return $this->hasMany(Place::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function plans()
    {
        return $this->hasMany(Plan::class);
    }
}
