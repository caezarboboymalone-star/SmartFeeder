<?php

namespace App\Http\Controllers;

use App\Models\MachineStatus;
use Illuminate\Http\Request;

class MachineController extends Controller
{
    // Heartbeat timeout: 60 seconds
    private const HEARTBEAT_TIMEOUT = 60;

    // Check if the ESP32 is still connected
    private function checkMachineStatus($machine)
    {
        if (!$machine) {
            return null;
        }

        if (
            !$machine->last_seen ||
            now()->subSeconds(self::HEARTBEAT_TIMEOUT)
                ->greaterThan($machine->last_seen)
        ) {
            $machine->device_status = 'offline';
        }

        return $machine;
    }

    // Display all machine statuses
    public function index()
    {
        $machines = MachineStatus::latest('last_seen')
            ->get()
            ->map(function ($machine) {
                return $this->checkMachineStatus($machine);
            });

        return response()->json([
            'success' => true,
            'data' => $machines
        ]);
    }

    // Receive heartbeat/status from ESP32
    public function updateStatus(Request $request)
    {
        $validated = $request->validate([
            'device_name' => 'required|string|max:100',
            'device_status' => 'required|in:online,offline',
            'ip_address' => 'nullable|ip',
            'remarks' => 'nullable|string',
        ]);

        $machine = MachineStatus::updateOrCreate(
            ['device_name' => $validated['device_name']],
            [
                'device_status' => $validated['device_status'],
                'last_seen' => now(),
                'ip_address' => $validated['ip_address'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Machine heartbeat received.',
            'data' => $machine
        ]);
    }

    // Display latest machine status
    public function latest()
    {
        $machine = MachineStatus::latest('last_seen')->first();

        $machine = $this->checkMachineStatus($machine);

        return response()->json([
            'success' => true,
            'data' => $machine
        ]);
    }
}
