<?php

namespace App\Http\Controllers;

use App\Models\AiPredictionHistory;
use App\Models\FeedingRecord;
use App\Models\MachineStatus;
use App\Models\SensorReading;
use App\Services\FeedAvailabilityService;
use App\Services\ShadowPredictionHistoryStore;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class DashboardController extends Controller
{
    public function index(Request $request, FeedAvailabilityService $feedAvailability, ShadowPredictionHistoryStore $shadowHistory)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $today = CarbonImmutable::today(config('app.timezone'));
        $from = isset($validated['from'])
            ? CarbonImmutable::createFromFormat('!Y-m-d', $validated['from'], config('app.timezone'))
            : $today->subDays(27);
        $to = isset($validated['to'])
            ? CarbonImmutable::createFromFormat('!Y-m-d', $validated['to'], config('app.timezone'))
            : $today;

        if ($from->gt($to)) {
            throw ValidationException::withMessages(['from' => 'The start date must be on or before the end date.']);
        }

        if ($to->gt($today)) {
            throw ValidationException::withMessages(['to' => 'The end date cannot be in the future.']);
        }

        if ($from->diffInDays($to) > 30) {
            throw ValidationException::withMessages(['to' => 'Choose a date range of 31 days or fewer.']);
        }

        $latestSensor = SensorReading::query()
            ->orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->first();
        $availability = $feedAvailability->current();

        $machine = MachineStatus::query()
            ->orderByDesc('last_seen')
            ->orderByDesc('id')
            ->first();
        $heartbeatAt = $machine?->last_seen;
        $isMachineOnline = strtolower((string) $machine?->device_status) === 'online'
            && $heartbeatAt !== null
            && ! $heartbeatAt->isFuture()
            && $heartbeatAt->gte(now()->subSeconds(60));

        $todayRecords = FeedingRecord::query()
            ->whereBetween('feeding_datetime', [$today->startOfDay(), $today->endOfDay()]);
        $todayStats = [
            'total' => (clone $todayRecords)->count(),
            'completed' => (clone $todayRecords)->whereRaw('LOWER(feeding_status) = ?', ['completed'])->count(),
            'failed' => (clone $todayRecords)->whereRaw('LOWER(feeding_status) = ?', ['failed'])->count(),
        ];

        $records = FeedingRecord::query()
            ->whereBetween('feeding_datetime', [$from->startOfDay(), $to->endOfDay()])
            ->get(['feeding_datetime', 'feeding_status', 'feeding_mode']);

        $daily = [];
        $weekly = [];
        for ($day = $from; $day->lte($to); $day = $day->addDay()) {
            $key = $day->toDateString();
            $daily[$key] = ['label' => $day->format('M j'), 'count' => 0];
            $weekStart = $day->startOfWeek()->toDateString();
            $weekly[$weekStart] ??= [
                'label' => $day->startOfWeek()->format('M j'),
                'count' => 0,
            ];
        }

        $modes = ['manual' => 0, 'scheduled' => 0, 'other' => 0];
        $outcomes = ['completed' => 0, 'failed' => 0, 'other' => 0];

        foreach ($records as $record) {
            $dateKey = $record->feeding_datetime->toDateString();
            if (isset($daily[$dateKey])) {
                $daily[$dateKey]['count']++;
            }

            $weekKey = $record->feeding_datetime->startOfWeek()->toDateString();
            if (isset($weekly[$weekKey])) {
                $weekly[$weekKey]['count']++;
            }

            $mode = strtoupper(trim((string) $record->feeding_mode));
            if ($mode === 'MANUAL') {
                $modes['manual']++;
            } elseif (in_array($mode, ['SCHEDULED', 'AUTOMATIC'], true)) {
                $modes['scheduled']++;
            } else {
                $modes['other']++;
            }

            $status = strtolower(trim((string) $record->feeding_status));
            if (array_key_exists($status, $outcomes) && $status !== 'other') {
                $outcomes[$status]++;
            } else {
                $outcomes['other']++;
            }
        }

        $recentActivities = FeedingRecord::query()
            ->orderByDesc('feeding_datetime')
            ->orderByDesc('id')
            ->limit(8)
            ->get(['id', 'feeding_datetime', 'feeding_mode', 'duration_seconds', 'feeding_status', 'remarks']);

        $legacyPredictionCount = Schema::hasTable('ai_prediction_histories')
            ? AiPredictionHistory::query()->count()
            : null;

        return view('dashboard', [
            'machine' => $machine,
            'machineStatus' => $isMachineOnline ? 'ONLINE' : 'OFFLINE',
            'isMachineOnline' => $isMachineOnline,
            'sensor' => $latestSensor,
            'sensorStatus' => strtoupper((string) $latestSensor?->feed_status),
            'feedAvailability' => $availability,
            'sensorRecordedAt' => $availability['updated_at'],
            'todayStats' => $todayStats,
            'analytics' => [
                'daily' => array_values($daily),
                'weekly' => array_values($weekly),
                'modes' => $modes,
                'outcomes' => $outcomes,
                'rangeTotal' => $records->count(),
            ],
            'recentActivities' => $recentActivities,
            'legacyPredictionCount' => $legacyPredictionCount,
            'shadowPredictionCount' => $shadowHistory->count(),
            'filterFrom' => $from->toDateString(),
            'filterTo' => $to->toDateString(),
        ]);
    }
}
