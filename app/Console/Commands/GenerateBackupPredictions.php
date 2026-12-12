<?php

namespace App\Console\Commands;

use App\Models\FeedingRecord;
use App\Services\BackupPredictionDataService;
use App\Services\BackupPredictionService;
use App\Services\ShadowPredictionHistoryStore;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class GenerateBackupPredictions extends Command
{
    protected $signature = 'ai:generate-shadow-predictions';

    protected $description = 'Generate command-free SmartFeeder AI shadow predictions for missed feeding periods';

    public function handle(
        BackupPredictionDataService $dataService,
        BackupPredictionService $aiService,
        ShadowPredictionHistoryStore $historyStore
    ): int {
        $now = now();
        $periods = DB::table('feeding_period_baselines')
            ->where('is_active', true)
            ->orderBy('expected_time')
            ->get(['period_name', 'expected_time']);

        if ($periods->isEmpty()) {
            $this->warn('No system-managed feeding periods are available.');

            return self::SUCCESS;
        }

        $saved = 0;

        foreach ($periods as $period) {
            $periodName = (string) $period->period_name;

            try {
                $scheduledAt = Carbon::parse(
                    $now->toDateString().' '.$period->expected_time,
                    $now->getTimezone()
                );
                $decisionAt = $scheduledAt->copy()->addMinutes(10);

                if ($decisionAt->gt($now)) {
                    continue;
                }

                $decisionKey = $scheduledAt->format('Y-m-d H:i:s').'|'.$periodName;

                if ($historyStore->hasDecision($decisionKey)) {
                    continue;
                }

                $completedByGrace = FeedingRecord::query()
                    ->where('feeding_status', 'completed')
                    ->whereBetween('feeding_datetime', [$scheduledAt, $decisionAt])
                    ->exists();

                if ($completedByGrace) {
                    continue;
                }

                $features = $dataService->collect($periodName, $scheduledAt);

                if ($features === null) {
                    $this->warn(
                        "Skipping {$periodName}: current sensor or required feeding history is unavailable."
                    );

                    continue;
                }

                $prediction = $aiService->predict($features);
                $this->assertShadowResponse($prediction);

                $entry = [
                    'decision_key' => $decisionKey,
                    'feeding_period' => $periodName,
                    'expected_feeding_at' => $scheduledAt->toIso8601String(),
                    'generated_at' => now()->toIso8601String(),
                    'features' => $features,
                    'model_version' => $prediction['model_version'],
                    'data_provenance' => $prediction['data_provenance'],
                    'backup_recommended' => $prediction['backup_recommended'],
                    'backup_probability' => $prediction['backup_probability'],
                    'threshold' => $prediction['threshold'],
                    'recommendation' => $prediction['recommendation'],
                    'shadow_mode' => true,
                    'automatic_backup_feeding_enabled' => false,
                    'feeding_command_created' => false,
                ];

                if (! $historyStore->appendIfMissing($entry)) {
                    continue;
                }

                $saved++;
                $this->info(
                    "Shadow prediction recorded for {$periodName} at ".$scheduledAt->format('Y-m-d H:i:s')
                );
            } catch (Throwable $exception) {
                Log::error('SmartFeeder shadow prediction failed', [
                    'period' => $periodName,
                    'error' => $exception->getMessage(),
                ]);

                $this->error(
                    "Shadow prediction failed for {$periodName}: {$exception->getMessage()}"
                );
            }
        }

        if ($saved === 0) {
            $this->info('No new eligible missed feeding periods were available for shadow prediction.');
        }

        return self::SUCCESS;
    }

    /**
     * @param array<string, mixed> $prediction
     */
    private function assertShadowResponse(array $prediction): void
    {
        if (
            ($prediction['success'] ?? false) !== true
            || ($prediction['shadow_mode'] ?? false) !== true
            || ($prediction['automatic_backup_feeding_enabled'] ?? true) !== false
            || ($prediction['feeding_command_created'] ?? true) !== false
            || ($prediction['model_version'] ?? null)
                !== 'SmartFeeder Synthetic Backup Recommendation Candidate v1'
            || ($prediction['data_provenance'] ?? null)
                !== 'SYNTHETIC SIMULATED DATA — NOT REAL FARM DATA'
            || ! in_array($prediction['backup_recommended'] ?? null, [0, 1], true)
            || ! is_numeric($prediction['backup_probability'] ?? null)
            || ! is_numeric($prediction['threshold'] ?? null)
            || ! is_string($prediction['recommendation'] ?? null)
        ) {
            throw new \RuntimeException('The AI service returned an invalid shadow response.');
        }
    }
}
