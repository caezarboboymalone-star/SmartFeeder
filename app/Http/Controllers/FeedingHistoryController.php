<?php

namespace App\Http\Controllers;

use App\Models\FeedingRecord;
use Illuminate\Http\Request;

class FeedingHistoryController extends Controller
{
    public function index(Request $request)
    {
        // Search and filter records
        $query = FeedingRecord::query()->select([
            'id',
            'feeding_datetime',
            'feeding_mode',
            'duration_seconds',
            'feeding_status',
            'remarks',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('feeding_mode', 'LIKE', "%{$search}%")
                    ->orWhere('feeding_status', 'LIKE', "%{$search}%")
                    ->orWhere('remarks', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('feeding_status', $request->status);
        }

        if ($request->filled('feeding_mode')) {
            $query->where('feeding_mode', $request->feeding_mode);
        }

        if ($request->filled('date')) {
            $query->whereDate('feeding_datetime', $request->date);
        }

        // Display newest records first
        $records = $query
            ->orderByDesc('feeding_datetime')
            ->paginate(10)
            ->withQueryString();

        // Overall summary
        $totalFeedings = FeedingRecord::count();

        $successfulFeedings = FeedingRecord::where(
            'feeding_status',
            'completed'
        )->count();

        $failedFeedings = FeedingRecord::where(
            'feeding_status',
            'failed'
        )->count();

        return view('feeding_history.index', compact(
            'records',
            'totalFeedings',
            'successfulFeedings',
            'failedFeedings'
        ));
    }
}
