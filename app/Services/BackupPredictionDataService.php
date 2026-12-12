<?php

namespace App\Services;

use App\Models\FeedingRecord;
use App\Models\SensorReading;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BackupPredictionDataService
{
    private const LOOKBACK_PERIODS = 21;

    private const GRACE_MINUTES = 10;

    private const SENSOR_MAX_AGE_SECONDS = 60;

    private const EXPECTED_PERIODS = ['Morning', 'Noon', 'Afternoon'];

    /**
     * Collect only values present by the missed-period decision time.
     * Returns null when real sensor or feeding-history data is unavailable.
     *
     * @return array{feeding_period: string, sensor_state_at_decision: string, recent_missed_rate_7d: float, hours_since_last_completed_feeding: float}|null
     */
    public function collect(string $periodName, Carbon $scheduledAt): ?array
    {
        $periodName = $this->normalizePeriod($periodName);

        if ($periodName === null) {
            return null;
        }

        $decisionAt = $scheduledAt->copy()->addMinutes(self::GRACE_MINUTES);
        $sensor = SensorReading::query()
            ->where('recorded_at', '<=', $decisionAt)
            ->where(
                'recorded_at',
                '>=',
                $decisionAt->copy()->subSeconds(self::SENSOR_MAX_AGE_SECONDS)
            )
            ->latest('recorded_at')
            ->first();

        $sensorState = match (strtoupper((string) $sensor?->feed_status)) {
            'DETECTED', 'FEED_DETECTED' => 'FEED_DETECTED',
            'NOT_DETECTED', 'NO_FEED' => 'NO_FEED',
            default => null,
        };

        if ($sensorState === null) {
            return null;
        }

        $lastCompletedRecord = FeedingRecord::query()
            ->where('feeding_status', 'completed')
            ->where('feeding_datetime', '<=', $scheduledAt)
            ->latest('feeding_datetime')
            ->first(['feeding_datetime']);

        if (! $lastCompletedRecord?->feeding_datetime) {
            return null;
        }

        $periods = DB::table('feeding_period_baselines')
            ->where('is_active', true)
            ->orderBy('expected_time')
            ->get(['period_name', 'expected_time']);

        if (! $this->hasFixedPeriods($periods)) {
            return null;
        }

        $occurrences = $this->recentOccurrences($periods, $scheduledAt);

        if (count($occurrences) !== self::LOOKBACK_PERIODS) {
            return null;
        }

        $historyStart = $occurrences[0];
        $historyEnd = $occurrences[array_key_last($occurrences)]
            ->copy()
            ->addMinutes(self::GRACE_MINUTES);

        $completedTimes = FeedingRecord::query()
            ->where('feeding_status', 'completed')
            ->whereBetween('feeding_datetime', [$historyStart, $historyEnd])
            ->get(['feeding_datetime'])
            ->map(fn (FeedingRecord $record): int =>
                $record->feeding_datetime->getTimestamp()
            );

        $missedPeriods = 0;

        foreach ($occurrences as $occurrence) {
            $scheduledTimestamp = $occurrence->getTimestamp();
            $graceEndTimestamp = $occurrence
                ->copy()
                ->addMinutes(self::GRACE_MINUTES)
                ->getTimestamp();

            $completedWithinGrace = $completedTimes->contains(
                fn (int $completedTimestamp): bool =>
                    $completedTimestamp >= $scheduledTimestamp
                    && $completedTimestamp <= $graceEndTimestamp
            );

            if (! $completedWithinGrace) {
                $missedPeriods++;
            }
        }

        $elapsedSeconds = max(
            1,
            $decisionAt->getTimestamp()
                - $lastCompletedRecord->feeding_datetime->getTimestamp()
        );

        return [
            'feeding_period' => $periodName,
            'sensor_state_at_decision' => $sensorState,
            'recent_missed_rate_7d' => round(
                $missedPeriods / self::LOOKBACK_PERIODS,
                6
            ),
            'hours_since_last_completed_feeding' => round(
                $elapsedSeconds / 3600,
                2
            ),
        ];
    }

    private function normalizePeriod(string $periodName): ?string
    {
        foreach (self::EXPECTED_PERIODS as $expectedPeriod) {
            if (strcasecmp(trim($periodName), $expectedPeriod) === 0) {
                return $expectedPeriod;
            }
        }

        return null;
    }

    private function hasFixedPeriods(Collection $periods): bool
    {
        $names = $periods
            ->pluck('period_name')
            ->map(fn (string $name): string => $this->normalizePeriod($name))
            ->filter()
            ->sort()
            ->values()
            ->all();

        $expected = self::EXPECTED_PERIODS;
        sort($expected);

        return count($names) === count(self::EXPECTED_PERIODS)
            && $names === $expected;
    }

    /**
     * @return list<Carbon>
     */
    private function recentOccurrences(
        Collection $periods,
        Carbon $scheduledAt
    ): array {
        $occurrences = [];

        for ($daysBack = 8; $daysBack >= 0; $daysBack--) {
            $date = Carbon::instance($scheduledAt)
                ->subDays($daysBack)
                ->toDateString();

            foreach ($periods as $period) {
                $occurrence = Carbon::parse(
                    $date.' '.$period->expected_time,
                    $scheduledAt->getTimezone()
                );

                if ($occurrence->lt($scheduledAt)) {
                    $occurrences[] = $occurrence;
                }
            }
        }

        usort(
            $occurrences,
            fn (Carbon $left, Carbon $right): int =>
                $left->getTimestamp() <=> $right->getTimestamp()
        );

        return array_slice($occurrences, -self::LOOKBACK_PERIODS);
    }
}
