<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;

class BackupPredictionService
{
    private const FEATURES = [
        'feeding_period',
        'sensor_state_at_decision',
        'recent_missed_rate_7d',
        'hours_since_last_completed_feeding',
    ];

    public function predict(array $features): array
    {
        $featureNames = array_keys($features);
        sort($featureNames);
        $expectedNames = self::FEATURES;
        sort($expectedNames);

        if ($featureNames !== $expectedNames) {
            throw new InvalidArgumentException(
                'The SmartFeeder candidate requires exactly four features.'
            );
        }

        if (
            ! in_array($features['feeding_period'], ['Morning', 'Noon', 'Afternoon'], true)
            || ! in_array($features['sensor_state_at_decision'], ['FEED_DETECTED', 'NO_FEED'], true)
            || ! is_numeric($features['recent_missed_rate_7d'])
            || (float) $features['recent_missed_rate_7d'] < 0
            || (float) $features['recent_missed_rate_7d'] > 1
            || ! is_numeric($features['hours_since_last_completed_feeding'])
            || (float) $features['hours_since_last_completed_feeding'] <= 0
        ) {
            throw new InvalidArgumentException(
                'One or more SmartFeeder candidate features are invalid.'
            );
        }

        $payload = [];
        foreach (self::FEATURES as $feature) {
            $payload[$feature] = $features[$feature];
        }

        $baseUrl = rtrim((string) config('services.smartfeeder_ai.url'), '/');
        $timeout = (int) config('services.smartfeeder_ai.timeout', 10);

        $response = Http::acceptJson()
            ->timeout($timeout)
            ->post($baseUrl.'/predict', $payload);

        if (! $response->successful()) {
            throw new RuntimeException(
                'AI shadow prediction failed with HTTP '.$response->status().'.'
            );
        }

        $prediction = $response->json();

        if (
            ! is_array($prediction)
            || ($prediction['success'] ?? false) !== true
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
            throw new RuntimeException(
                'The AI service returned an invalid shadow prediction contract.'
            );
        }

        return $prediction;
    }
}
