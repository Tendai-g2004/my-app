<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\Gate;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Display comprehensive database-driven reports.
     */
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        // Base query with date filtering
        $baseLogs = AccessLog::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        // 1. Overall Totals in Period
        $totalScans = (clone $baseLogs)->count();
        $grantedScans = (clone $baseLogs)->where('result', 'GRANTED')->count();
        $deniedScans = (clone $baseLogs)->where('result', 'DENIED')->count();
        $reviewScans = (clone $baseLogs)->where('result', 'REVIEW')->count();

        $grantRate = $totalScans > 0 ? round(($grantedScans / $totalScans) * 100, 1) : 0;

        // 2. Daily Access Statistics (Today by Hour)
        $todayHourly = $this->getTodayHourlyStats();

        // 3. Weekly Access Statistics (Last 7 Days)
        $weeklyStats = $this->getWeeklyStats();

        // 4. Monthly Trend (Past 6 Months)
        $monthlyStats = $this->getMonthlyStats();

        // 5. Most Frequently Detected Vehicles (Leaderboard)
        $topVehicles = (clone $baseLogs)
            ->select('plate_number', DB::raw('count(*) as scan_count'), DB::raw('max(created_at) as last_seen'))
            ->groupBy('plate_number')
            ->orderByDesc('scan_count')
            ->take(8)
            ->get();

        // Attach vehicle details to top detected
        foreach ($topVehicles as $top) {
            $matched = Vehicle::where('plate_number', $top->plate_number)->first();
            $top->owner_name = $matched?->owner_name ?? 'Unregistered / Visitor';
            $top->vehicle_type = $matched?->vehicle_type ?? 'Unknown';
            $top->status = $matched?->status ?? 'unregistered';
        }

        // 6. Gate Activity Breakdown
        $gateActivity = Gate::withCount(['accessLogs' => function ($q) use ($startDate, $endDate) {
            $q->whereDate('created_at', '>=', $startDate)->whereDate('created_at', '<=', $endDate);
        }])->get();

        return view('reports.index', compact(
            'startDate',
            'endDate',
            'totalScans',
            'grantedScans',
            'deniedScans',
            'reviewScans',
            'grantRate',
            'todayHourly',
            'weeklyStats',
            'monthlyStats',
            'topVehicles',
            'gateActivity'
        ));
    }

    /**
     * Export access logs to CSV with active filters.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $resultFilter = $request->input('result');

        $query = AccessLog::with(['vehicle', 'gate'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        if (!empty($resultFilter)) {
            $query->where('result', strtoupper($resultFilter));
        }

        $logs = $query->orderBy('created_at', 'desc')->get();

        $filename = "smartgate_report_" . date('Y-m-d_His') . ".csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($logs) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // CSV Header
            fputcsv($file, [
                'Log ID',
                'Date & Time',
                'License Plate',
                'Vehicle Owner',
                'Vehicle Type',
                'Gate Name',
                'Gate Location',
                'Access Result',
                'Confidence (%)',
                'Decision Reason',
                'Operator Notes',
            ]);

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->created_at->format('Y-m-d H:i:s'),
                    $log->plate_number,
                    $log->vehicle?->owner_name ?? 'Unregistered',
                    $log->vehicle?->vehicle_type ?? 'N/A',
                    $log->gate?->name ?? 'Main Gate',
                    $log->gate?->location ?? 'Main Entrance',
                    $log->result,
                    $log->confidence . '%',
                    $log->decision_reason,
                    $log->operator_notes,
                ]);
            }

            fclose($file);
        }, 200, $headers);
    }

    /**
     * Printable view optimized for PDF generation via browser print.
     */
    public function printReport(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        $logs = AccessLog::with(['vehicle', 'gate'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest()
            ->take(100)
            ->get();

        $totalScans = $logs->count();
        $grantedScans = $logs->where('result', 'GRANTED')->count();
        $deniedScans = $logs->where('result', 'DENIED')->count();
        $reviewScans = $logs->where('result', 'REVIEW')->count();

        $gates = Gate::withCount('accessLogs')->get();

        return view('reports.print', compact(
            'startDate',
            'endDate',
            'logs',
            'totalScans',
            'grantedScans',
            'deniedScans',
            'reviewScans',
            'gates'
        ));
    }

    /**
     * Today's stats grouped by 2-hour slots.
     */
    protected function getTodayHourlyStats(): array
    {
        $hours = ['00-04', '04-08', '08-12', '12-16', '16-20', '20-24'];
        $counts = [0, 0, 0, 0, 0, 0];

        $todayLogs = AccessLog::whereDate('created_at', Carbon::today())->get();
        foreach ($todayLogs as $log) {
            $h = (int) $log->created_at->format('H');
            $slot = min(5, (int) floor($h / 4));
            $counts[$slot]++;
        }

        return ['labels' => $hours, 'counts' => $counts];
    }

    /**
     * Past 7 days statistics.
     */
    protected function getWeeklyStats(): array
    {
        $labels = [];
        $granted = [];
        $denied = [];
        $review = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $labels[] = Carbon::now()->subDays($i)->format('D, M d');

            $granted[] = AccessLog::whereDate('created_at', $date)->where('result', 'GRANTED')->count();
            $denied[] = AccessLog::whereDate('created_at', $date)->where('result', 'DENIED')->count();
            $review[] = AccessLog::whereDate('created_at', $date)->where('result', 'REVIEW')->count();
        }

        return compact('labels', 'granted', 'denied', 'review');
    }

    /**
     * Past 6 months statistics.
     */
    protected function getMonthlyStats(): array
    {
        $labels = [];
        $counts = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $labels[] = $month->format('M Y');
            $counts[] = AccessLog::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        return compact('labels', 'counts');
    }
}
