<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedingSchedule extends Model
{
    protected $fillable = [
        'feeding_date',
        'feeding_time',
        'feed_amount',
        'duration_seconds',
        'days',
        'is_active',
        'status',
        'notes',
    ];

    protected $casts = [
        'feeding_date' => 'date',
        'is_active' => 'boolean',
        'feed_amount' => 'decimal:2',
        'duration_seconds' => 'decimal:2',
    ];
}