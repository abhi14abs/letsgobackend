<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollectionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'collection_id',
        'item_type',
        'item_id',
        'notes',
    ];

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

    public function getItemAttribute()
    {
        return match ($this->item_type) {
            'place' => Place::with('category')->find($this->item_id),
            'event' => Event::with('category')->find($this->item_id),
            'plan' => Plan::with(['category', 'host'])->find($this->item_id),
            default => null,
        };
    }
}
