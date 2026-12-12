<?php

namespace App\Services;

use App\Models\SensorReading;
use Illuminate\Support\Carbon;

class FeedAvailabilityService
{
    private const SENSOR_MAX_AGE_SECONDS = 60;

    /**
     * @return array{
     *     available: bool,
     *     status: string,
     *     reason_code: string|null,
     *     message: string,
     *     updated_at: Carbon|null
     * }
     */
    public function current(): array
    {
        $reading = SensorReading::query()
            ->orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->first();

        if (! $reading) {
            return $this->unverified(
                'SENSOR_READING_MISSING',
                'Feeding cannot be executed because feed availability cannot be verified: no sensor reading is available.',
            );
        }

        $feedStatus = strtoupper(trim((string) $reading->feed_status));

        if (! in_array($feedStatus, ['DETECTED', 'NOT_DETECTED'], true)) {
            return $this->unverified(
                'SENSOR_READING_INVALID',
                'Feeding cannot be executed because feed availability cannot be verified: the sensor reading is invalid.',
                $reading->recorded_at,
            );
        }

        $recordedAt = $reading->recorded_at;

        if (
            ! $recordedAt
            || $recordedAt->isFuture()
            || $recordedAt->lt(now()->subSeconds(self::SENSOR_MAX_AGE_SECONDS))
        ) {
            return $this->unverified(
                'SENSOR_READING_STALE',
                'Feeding cannot be executed because feed availability cannot be verified: the sensor reading is stale.',
                $recordedAt,
            );
        }

        if ($feedStatus === 'NOT_DETECTED') {
            return [
                'available' => false,
                'status' => 'NO FEED',
                'reason_code' => 'NO_FEED_AVAILABLE',
                'message' => 'Feeding cannot be executed. No feed is available in the container.',
                'updated_at' => $recordedAt,
            ];
        }

        return [
            'available' => true,
            'status' => 'FEED DETECTED',
            'reason_code' => null,
            'message' => 'Feed is available in the container.',
            'updated_at' => $recordedAt,
        ];
    }

    /** @return array{available: false, status: 'UNVERIFIED', reason_code: string, message: string, updated_at: Carbon|null} */
    private function unverified(
        string $reasonCode,
        string $message,
        ?Carbon $updatedAt = null,
    ): array {
        return [
            'available' => false,
            'status' => 'UNVERIFIED',
            'reason_code' => $reasonCode,
            'message' => $message,
            'updated_at' => $updatedAt,
        ];
    }
}
