<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiPredictionHistory extends Model
{
    protected $table = 'ai_prediction_histories';

    protected $fillable = [
        'source_schedule_id',
        'chicken_group_id',
        'expected_feeding_at',
        'backup_command_id',
        'day_index',
        'day_of_week',
        'feeding_period',
        'scheduled_hour',
        'chicken_count',
        'recent_failure_rate',
        'machine_online_before_schedule',
        'wifi_available_before_schedule',
        'backup_needed',
        'backup_probability',
        'threshold',
        'recommendation',
    ];

    protected function casts(): array
    {
        return [
            'expected_feeding_at' => 'datetime',
            'backup_needed' => 'boolean',
            'machine_online_before_schedule' => 'boolean',
            'wifi_available_before_schedule' => 'boolean',
            'backup_probability' => 'decimal:4',
            'threshold' => 'decimal:4',
            'recent_failure_rate' => 'decimal:4',
        ];
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(
            FeedingSchedule::class,
            'source_schedule_id'
        );
    }

    public function chickenGroup(): BelongsTo
    {
        return $this->belongsTo(ChickenGroup::class);
    }

    public function backupCommand(): BelongsTo
    {
        return $this->belongsTo(
            FeedingCommand::class,
            'backup_command_id'
        );
    }
}
