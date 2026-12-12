<?php

namespace App\Http\Controllers;

use App\Models\FeedingRecord;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeedingController extends Controller
{
    public function index()
    {
        $records = FeedingRecord::query()
            ->latest('feeding_datetime')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $records,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'feeding_datetime' => 'nullable|date',

            'feeding_mode' => [
                'required',
                Rule::in(['AUTOMATIC', 'MANUAL']),
            ],

            'duration_seconds' => 'required|numeric|min:0',

            'feeding_status' => [
                'sometimes',
                Rule::in(['completed', 'failed', 'pending']),
            ],

            'remarks' => 'nullable|string',
        ]);

        $validated['feeding_datetime'] =
            $validated['feeding_datetime'] ?? now();

        $validated['feeding_status'] =
            $validated['feeding_status'] ?? 'completed';

        $validated['feed_amount'] = null;

        $record = FeedingRecord::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Feeding record saved successfully.',
            'data' => $record,
        ], 201);
    }

    public function show(FeedingRecord $feedingRecord)
    {
        return response()->json([
            'success' => true,
            'data' => $feedingRecord,
        ]);
    }
}
