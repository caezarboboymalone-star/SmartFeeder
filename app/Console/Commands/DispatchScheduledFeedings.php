<?php

namespace App\Console\Commands;

use App\Models\FeedingCommand;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DispatchScheduledFeedings extends Command
{
    protected $signature = 'feeding:dispatch-scheduled';

    protected $description = 'Create commands for due automatic feeding periods';

    private const DURATION_SECONDS = 0.80;

    public function handle(): int
    {
        $now = now();
        $windowStart = $now->copy()->subMinutes(2);

        $periods = DB::table('feeding_period_baselines')
            ->where('is_active', true)
            ->orderBy('expected_time')
            ->get();

        if ($periods->isEmpty()) {
            $this->warn('No active automatic feeding schedules found.');

            return self::SUCCESS;
        }

        foreach ($periods as $period) {
            $scheduledAt = Carbon::parse(
                $now->toDateString() . ' ' . $period->expected_time
            );

            if (
                $scheduledAt->gt($now) ||
                $scheduledAt->lt($windowStart)
            ) {
                continue;
            }

            try {
                DB::transaction(function () use ($period, $scheduledAt) {

                    DB::table('feeding_period_baselines')
                        ->where('id', $period->id)
                        ->lockForUpdate()
                        ->first();

                    $alreadyCreated = FeedingCommand::where(
                        'scheduled_for',
                        $scheduledAt
                    )
                        ->where('feeding_mode', 'AUTOMATIC')
                        ->where('is_backup', false)
                        ->exists();

                    if ($alreadyCreated) {
                        return;
                    }

                    FeedingCommand::create([
                        'command_uuid' => (string) Str::uuid(),
                        'source_schedule_id' => null,
                        'feeding_mode' => 'AUTOMATIC',
                        'duration_seconds' => self::DURATION_SECONDS,
                        'scheduled_for' => $scheduledAt,
                        'status' => 'pending',
                        'is_backup' => false,
                    ]);

                    $this->info(
                        "Automatic feeding command created for {$period->period_name}"
                    );
                });

            } catch (\Throwable $e) {
                report($e);

                $this->error(
                    "Failed to create command for {$period->period_name}: {$e->getMessage()}"
                );
            }
        }

        return self::SUCCESS;
    }
}
