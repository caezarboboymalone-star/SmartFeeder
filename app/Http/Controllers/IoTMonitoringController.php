<?php

namespace App\Http\Controllers;

use App\Models\MachineStatus;
use App\Services\FeedAvailabilityService;
use Carbon\Carbon;
use Illuminate\View\View;

class IoTMonitoringController extends Controller
{
    public function index(FeedAvailabilityService $feedAvailability): View
    {
        $sensor = $feedAvailability->current();

        $machine = MachineStatus::query()->latest('last_seen')->first();
        $machineIsOnline = $machine
            && $machine->last_seen
            && Carbon::parse($machine->last_seen)->greaterThanOrEqualTo(
                now()->subSeconds(60)
            )
            && strtolower((string) $machine->device_status) === 'online';

        return view('iot_monitoring.index', [
            'sensorStatus' => $sensor['status'],
            'sensorMessage' => $sensor['message'],
            'sensorUpdatedAt' => $sensor['updated_at'],
            'machineStatus' => $machineIsOnline ? 'Online' : 'Offline',
        ]);
    }
}
