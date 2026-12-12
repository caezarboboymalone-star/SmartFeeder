<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FeedingCommand;
use App\Models\FeedingRecord;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FeedingCommandController extends Controller
{
    private const DURATION_SECONDS = 0.80;
    private const NOTIFICATION_OWNER_ID = 1;

    public function manual(): JsonResponse
    {
        $command = FeedingCommand::create([
            'command_uuid' => (string) Str::uuid(),
            'source_schedule_id' => null,
            'feeding_mode' => 'MANUAL',
            'duration_seconds' => self::DURATION_SECONDS,
            'scheduled_for' => null,
            'status' => 'pending',
            'is_backup' => false,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Manual feeding command queued successfully.',
            'command_uuid' => $command->command_uuid,
            'status' => $command->status,
        ], 201);
    }

    public function next(): JsonResponse
    {
        $command = DB::transaction(function () {

            $command = FeedingCommand::query()
                ->where('status', 'pending')
                ->where(function ($query) {
                    $query->where('is_backup', false)
                        ->orWhereNull('is_backup');
                })
                ->whereIn('feeding_mode', ['MANUAL', 'AUTOMATIC'])
                ->where(function ($query) {
                    $query->whereNull('scheduled_for')
                        ->orWhere('scheduled_for', '<=', now());
                })
                ->orderBy('created_at')
                ->lockForUpdate()
                ->first();

            if (! $command) {
                return null;
            }

            $command->update([
                'status' => 'processing',
                'started_at' => now(),
            ]);

            return $command->fresh();
        });

        if (! $command) {
            return response()->json([
                'ok' => true,
                'command' => null,
            ]);
        }

        return response()->json([
            'ok' => true,
            'command' => [
                'id' => $command->id,
                'command_uuid' => $command->command_uuid,
                'feeding_mode' => $command->feeding_mode,
                'duration_seconds' => self::DURATION_SECONDS,
                'monitor_feed_outlet' => true,
            ],
        ]);
    }

    public function complete(
        Request $request,
        FeedingCommand $feedingCommand
    ): JsonResponse {

        $validated = $request->validate([
            'command_uuid' => 'required|uuid',

            'feeding_status' => [
                'required',
                Rule::in(['completed', 'failed']),
            ],

            'feed_detection_status' => [
                'nullable',
                Rule::in([
                    'FEED_DETECTED',
                    'NO_FEED_DETECTED',
                    'SENSOR_ERROR',
                ]),
            ],

            'result_message' => 'nullable|string|max:1000',
        ]);

        $result = DB::transaction(function () use (
            $feedingCommand,
            $validated
        ) {

            $command = FeedingCommand::query()
                ->whereKey($feedingCommand->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($command->command_uuid !== $validated['command_uuid']) {
                return 'invalid_uuid';
            }

            if (in_array($command->status, ['completed', 'failed'], true)) {
                return 'already_processed';
            }

            if ($command->status !== 'processing') {
                return 'not_processing';
            }

            $servoStatus = $validated['feeding_status'];

            $feedDetection = $validated['feed_detection_status']
                ?? 'NOT_REPORTED';

            $message = $validated['result_message']
                ?? 'Servo operation result received.';

            $fullResult = $message
                . ' | Servo: ' . strtoupper($servoStatus)
                . ' | Outlet: ' . $feedDetection;

            // Update feeding command.
            $command->update([
                'status' => $servoStatus,
                'completed_at' => now(),
                'result_message' => $fullResult,
                'feed_detection_status' => $feedDetection,
            ]);

            // Save feeding record without assumed feed weight.
            FeedingRecord::create([
                'feeding_datetime' => now(),
                'feed_amount' => null,
                'feeding_mode' => $command->feeding_mode,
                'duration_seconds' => self::DURATION_SECONDS,
                'feeding_status' => $servoStatus,
                'feed_detection_status' => $feedDetection,
                'remarks' => $fullResult,
            ]);

            // Determine whether an alert is needed.
            $title = null;
            $notificationMessage = null;
            $notificationType = null;

            if ($servoStatus === 'failed') {
                $title = 'Servo Operation Failed';
                $notificationMessage =
                    'The servo could not complete the feeding operation. Please inspect the servo motor and connection.';
                $notificationType = 'error';

            } elseif ($feedDetection === 'NO_FEED_DETECTED') {
                $title = 'Feed Not Detected';
                $notificationMessage =
                    'The servo operation completed, but the outlet sensor did not detect feed passing through. Please inspect the dispenser.';
                $notificationType = 'warning';

            } elseif ($feedDetection === 'SENSOR_ERROR') {
                $title = 'Feed Sensor Error';
                $notificationMessage =
                    'The outlet sensor reported an error during feeding. Please inspect the sensor and its connection.';
                $notificationType = 'error';
            }

            // Create one notification for this completed command.
            if ($title !== null) {
                Notification::create([
                    'owner_id' => self::NOTIFICATION_OWNER_ID,
                    'title' => $title,
                    'message' => $notificationMessage,
                    'type' => $notificationType,
                    'is_read' => false,
                    'created_at' => now(),
                ]);
            }

            return 'success';
        });

        if ($result === 'invalid_uuid') {
            return response()->json([
                'ok' => false,
                'message' => 'Command UUID does not match.',
            ], 422);
        }

        if ($result === 'not_processing') {
            return response()->json([
                'ok' => false,
                'message' => 'Command is not currently processing.',
            ], 409);
        }

        if ($result === 'already_processed') {
            return response()->json([
                'ok' => true,
                'message' => 'Command was already processed. No duplicate record created.',
            ]);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Feeding result and notification processed successfully.',
        ]);
    }
}
