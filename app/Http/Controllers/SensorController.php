<?php

namespace App\Http\Controllers;

use App\Models\SensorReading;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    // Display sensor reading history
    public function index()
    {
        $readings = SensorReading::orderByDesc('recorded_at')
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Sensor readings retrieved successfully.',
            'data' => $readings
        ]);
    }

    // Receive IR sensor data from ESP32
    public function store(Request $request)
    {
        $validated = $request->validate([
            'feed_status' => 'required|in:DETECTED,NOT_DETECTED',
            'recorded_at' => 'nullable|date',
        ]);

        $reading = SensorReading::create([
            'feed_status' => $validated['feed_status'],
            'recorded_at' => $validated['recorded_at'] ?? now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'IR sensor reading saved successfully.',
            'data' => $reading
        ], 201);
    }

    // Retrieve the latest sensor reading
    public function latest()
    {
        $reading = SensorReading::orderByDesc('recorded_at')
            ->first();

        if (!$reading) {
            return response()->json([
                'success' => false,
                'message' => 'No sensor readings available.',
                'data' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Latest IR sensor reading retrieved successfully.',
            'data' => $reading
        ]);
    }
}
