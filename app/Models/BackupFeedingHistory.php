<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BackupFeedingHistory extends Model
{
    protected $table = 'backup_feeding_histories';

    protected $fillable = [
        'feeding_command_id',
        'source_schedule_id',
        'event_type',
        'status',
        'details',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
        ];
    }

    public function feedingCommand(): BelongsTo
    {
        return $this->belongsTo(
            FeedingCommand::class,
            'feeding_command_id'
        );
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(
            FeedingSchedule::class,
            'source_schedule_id'
        );
    }
}
