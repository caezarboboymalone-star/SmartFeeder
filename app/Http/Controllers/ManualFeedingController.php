<?php

namespace App\Http\Controllers;

use App\Models\FeedingCommand;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;

class ManualFeedingController extends Controller
{
    private const DURATION_SECONDS = 0.80;

    public function index(): View
    {
        return view('feeding-schedules.index');
    }

    public function feed(): RedirectResponse
    {
        try {
            FeedingCommand::create([
                'command_uuid' => (string) Str::uuid(),
                'source_schedule_id' => null,
                'feeding_mode' => 'MANUAL',
                'duration_seconds' => self::DURATION_SECONDS,
                'scheduled_for' => null,
                'status' => 'pending',
                'is_backup' => false,
            ]);

            return back()->with(
                'success',
                'Manual feeding command created successfully.'
            );

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Unable to create manual feeding command.'
            );
        }
    }
}