<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'plan_id',
        'user_id',
        'status',
        'role',
        'note',
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
