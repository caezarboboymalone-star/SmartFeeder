<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Report period
        $period = $request->get('period', 'weekly');

        if (! in_array($period, ['daily', 'weekly', 'monthly'])) {
            $period = 'weekly';
        }

        // Philippine time
        $today = Carbon::now('Asia/Manila');

        if ($period === 'daily') {
            $startDate = $today->copy()->startOfDay();
            $endDate = $today->copy()->endOfDay();
        } elseif ($period === 'monthly') {
            $startDate = $today->copy()->startOfMonth();
            $endDate = $today->copy()->endOfMonth();
        } else {
            $startDate = $today->copy()->startOfWeek();
            $endDate = $today->copy()->endOfWeek();
        }

        // FEEDING RECORDS
        $baseQuery = DB::table('feeding_records')
            ->select([
                'id',
                'feeding_datetime',
                'feeding_mode',
                'duration_seconds',
                'feeding_status',
                'remarks',
            ])
            ->whereBetween('feeding_datetime', [
                $startDate->format('Y-m-d H:i:s'),
                $endDate->format('Y-m-d H:i:s'),
            ]);

        // SUMMARY
        $totalFeedings = (clone $baseQuery)->count();

        $successfulFeedings = (clone $baseQuery)
            ->where('feeding_status', 'completed')
            ->count();

        $failedFeedings = (clone $baseQuery)
            ->where('feeding_status', 'failed')
            ->count();

        // FEEDING RECORDS TABLE
        $records = (clone $baseQuery)
            ->orderByDesc('feeding_datetime')
            ->paginate(10)
            ->withQueryString();

        return view('reports.index', compact(
            'period',
            'startDate',
            'endDate',
            'totalFeedings',
            'successfulFeedings',
            'failedFeedings',
            'records'
        ));
    }
}
