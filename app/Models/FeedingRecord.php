<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedingRecord extends Model
{
    protected $fillable = [
        'feeding_datetime',
        'feed_amount',
        'feeding_status',
        'feed_detection_status',
        'remarks',
        'feeding_mode',
        'duration_seconds',
    ];

    protected $casts = [
        'feeding_datetime' => 'datetime',
        'feed_amount' => 'decimal:2',
        'duration_seconds' => 'decimal:2',
    ];
}
