<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedingCommand extends Model
{
    protected $fillable = [
        'command_uuid',
        'source_schedule_id',
        'feeding_mode',
        'duration_seconds',
        'scheduled_for',
        'status',
        'started_at',
        'completed_at',
        'result_message',
        'feed_detection_status',
        'is_backup',
    ];

    protected $casts = [
        'duration_seconds' => 'decimal:2',
        'scheduled_for' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'is_backup' => 'boolean',
    ];
}