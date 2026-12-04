<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\Gate;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the SmartGate Security Monitoring Dashboard.
     */
    public function index()
    {
        // Seed initial sample data if tables are empty for immediate visualization
        $this->ensureInitialDataExists();

        // 1. Metric Counts
        $vehicleCount = Vehicle::count();
        $activeVehicleCount = Vehicle::where('status', 'active')->count();
        $accessCount = AccessLog::count();
        $grantedCount = AccessLog::where('result', 'GRANTED')->count();
        $deniedCount = AccessLog::where('result', 'DENIED')->count();
        $reviewCount = AccessLog::where('result', 'REVIEW')->count();

        $onlineGatesCount = Gate::where('status', 'online')->count();
        $offlineGatesCount = Gate::where('status', 'offline')->count();

        // 2. Gates List
        $gates = Gate::orderBy('id', 'asc')->get();

        // 3. Recent Access Logs
        $recentLogs = AccessLog::with(['vehicle', 'gate'])
            ->latest()
            ->take(8)
            ->get();

        // 4. Live Gate Activity Feed (combined events)
        $activityFeed = $this->getActivityFeed();

        // 5. System Activity Graph Data (Last 7 Days)
        $chartData = $this->getChartData();

        return view('dashboard', compact(
            'vehicleCount',
            'activeVehicleCount',
            'accessCount',
            'grantedCount',
            'deniedCount',
            'reviewCount',
            'onlineGatesCount',
            'offlineGatesCount',
            'gates',
            'recentLogs',
            'activityFeed',
            'chartData'
        ));
    }

    /**
     * JSON Endpoint for Live Dashboard updates.
     */
    public function liveFeedApi()
    {
        $recentLogs = AccessLog::with(['vehicle', 'gate'])
            ->latest()
            ->take(8)
            ->get()
            ->map(function (AccessLog $log) {
                return [
                    'id' => $log->id,
                    'plate_number' => $log->plate_number ?: ($log->vehicle?->plate_number ?? 'UNKNOWN'),
                    'confidence' => $log->confidence,
                    'result' => strtoupper((string) $log->result),
                    'decision_reason' => $log->decision_reason,
                    'owner_name' => $log->vehicle?->owner_name ?? 'Unregistered Vehicle',
                    'vehicle_type' => $log->vehicle?->vehicle_type ?? '—',
                    'gate_name' => $log->gate?->name ?? 'Main Gate',
                    'formatted_time' => $log->created_at?->format('d M Y, H:i') ?? '—',
                    'diff_for_humans' => $log->created_at?->diffForHumans() ?? '',
                    'vehicle' => $log->vehicle,
                    'gate' => $log->gate,
                ];
            });

        $stats = [
            'total_vehicles' => Vehicle::count(),
            'active_vehicles' => Vehicle::where('status', 'active')->count(),
            'total_access' => AccessLog::count(),
            'granted' => AccessLog::where('result', 'GRANTED')->count(),
            'denied' => AccessLog::where('result', 'DENIED')->count(),
            'review' => AccessLog::where('result', 'REVIEW')->count(),
            'online_gates' => Gate::where('status', 'online')->count(),
        ];

        return response()->json([
            'stats' => $stats,
            'recent_logs' => $recentLogs,
            'activity_feed' => $this->getActivityFeed(6),
            'chart_data' => $this->getChartData(),
        ]);
    }

    /**
     * Generate activity feed items.
     */
    protected function getActivityFeed(int $limit = 6): array
    {
        $feed = [];

        // Fetch recent logs
        $logs = AccessLog::with('gate')->latest()->take($limit)->get();
        foreach ($logs as $log) {
            $gateName = $log->gate?->name ?? 'Main Gate';
            if ($log->result === 'GRANTED') {
                $feed[] = [
                    'type' => 'granted',
                    'icon' => 'fa-circle-check',
                    'icon_color' => '#10b981',
                    'bg_color' => '#ecfdf5',
                    'title' => "Barrier Opened for {$log->plate_number}",
                    'description' => "Access granted at {$gateName} ({$log->confidence}% confidence)",
                    'time' => $log->created_at->diffForHumans(),
                ];
            } elseif ($log->result === 'DENIED') {
                $feed[] = [
                    'type' => 'denied',
                    'icon' => 'fa-circle-xmark',
                    'icon_color' => '#ef4444',
                    'bg_color' => '#fef2f2',
                    'title' => "Access Blocked: {$log->plate_number}",
                    'description' => $log->decision_reason ?: "Unauthorized access attempt at {$gateName}",
                    'time' => $log->created_at->diffForHumans(),
                ];
            } else {
                $feed[] = [
                    'type' => 'review',
                    'icon' => 'fa-triangle-exclamation',
                    'icon_color' => '#f59e0b',
                    'bg_color' => '#fffbeb',
                    'title' => "Review Required: {$log->plate_number}",
                    'description' => "Flagged for operator inspection at {$gateName}",
                    'time' => $log->created_at->diffForHumans(),
                ];
            }
        }

        return $feed;
    }

    /**
     * Compute 7-day trend chart data.
     */
    protected function getChartData(): array
    {
        $dates = [];
        $granted = [];
        $denied = [];
        $review = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $dates[] = Carbon::now()->subDays($i)->format('D, M d');

            $granted[] = AccessLog::whereDate('created_at', $date)->where('result', 'GRANTED')->count();
            $denied[] = AccessLog::whereDate('created_at', $date)->where('result', 'DENIED')->count();
            $review[] = AccessLog::whereDate('created_at', $date)->where('result', 'REVIEW')->count();
        }

        return [
            'labels' => $dates,
            'granted' => $granted,
            'denied' => $denied,
            'review' => $review,
        ];
    }

    /**
     * Ensure baseline data exists so dashboard is immediately functional.
     */
    protected function ensureInitialDataExists(): void
    {
        try {
            // Seed Gates if empty
            if (Gate::count() === 0) {
                Gate::create([
                    'name' => 'Gate A - Main Entrance',
                    'location' => 'Main Campus Entrance',
                    'status' => 'online',
                    'state' => 'closed',
                    'hardware_ip' => null,
                    'last_action' => 'System Boot',
                    'last_action_at' => now(),
                ]);
                Gate::create([
                    'name' => 'Gate B - Loading Bay',
                    'location' => 'South Delivery Terminal',
                    'status' => 'online',
                    'state' => 'closed',
                    'hardware_ip' => null,
                    'last_action' => 'Auto Calibration',
                    'last_action_at' => now(),
                ]);
                Gate::create([
                    'name' => 'Gate C - Executive Parking',
                    'location' => 'East Corporate Wing',
                    'status' => 'offline',
                    'state' => 'closed',
                    'hardware_ip' => null,
                    'last_action' => 'Maintenance Mode',
                    'last_action_at' => now()->subHours(4),
                ]);
            }

            // Seed sample vehicles if empty
            if (Vehicle::count() === 0) {
                $vehicles = [
                    ['plate_number' => 'CAS-8821', 'owner_name' => 'Tendai Guduri', 'vehicle_type' => 'SUV', 'status' => 'active'],
                    ['plate_number' => 'ABC-1234', 'owner_name' => 'Dr. Farai Moyo', 'vehicle_type' => 'Sedan', 'status' => 'active'],
                    ['plate_number' => 'AEE-4521', 'owner_name' => 'Kudakwashe Shumba', 'vehicle_type' => 'Truck', 'status' => 'active'],
                    ['plate_number' => 'AFB-9982', 'owner_name' => 'Grace Chidzero', 'vehicle_type' => 'Van', 'status' => 'active'],
                    ['plate_number' => 'BBR-3301', 'owner_name' => 'Tinashe Ncube', 'vehicle_type' => 'Sedan', 'status' => 'inactive'],
                    ['plate_number' => 'CAS-9900', 'owner_name' => 'Apex Logistics Corp', 'vehicle_type' => 'Truck', 'status' => 'active'],
                    ['plate_number' => 'GR-4451', 'owner_name' => 'Nyasha Sithole', 'vehicle_type' => 'Motorcycle', 'status' => 'active'],
                    ['plate_number' => 'SUS-0001', 'owner_name' => 'Suspended Account #12', 'vehicle_type' => 'Sedan', 'status' => 'inactive'],
                ];
                foreach ($vehicles as $v) {
                    Vehicle::create($v);
                }
            }

            // Seed sample access logs if empty
            if (AccessLog::count() === 0) {
                $mainGate = Gate::first();
                $v1 = Vehicle::where('plate_number', 'CAS-8821')->first();
                $v2 = Vehicle::where('plate_number', 'ABC-1234')->first();
                $v3 = Vehicle::where('plate_number', 'BBR-3301')->first();

                $now = Carbon::now();

                // Granted entry
                AccessLog::create([
                    'gate_id' => $mainGate?->id,
                    'vehicle_id' => $v1?->id,
                    'plate_number' => 'CAS-8821',
                    'confidence' => 96.8,
                    'result' => 'GRANTED',
                    'decision_reason' => 'Authorized Access: Active registered vehicle (Tendai Guduri / SUV).',
                    'created_at' => $now->copy()->subMinutes(12),
                ]);

                // Granted entry 2
                AccessLog::create([
                    'gate_id' => $mainGate?->id,
                    'vehicle_id' => $v2?->id,
                    'plate_number' => 'ABC-1234',
                    'confidence' => 94.2,
                    'result' => 'GRANTED',
                    'decision_reason' => 'Authorized Access: Active registered vehicle (Dr. Farai Moyo / Sedan).',
                    'created_at' => $now->copy()->subMinutes(45),
                ]);

                // Denied inactive entry
                AccessLog::create([
                    'gate_id' => $mainGate?->id,
                    'vehicle_id' => $v3?->id,
                    'plate_number' => 'BBR-3301',
                    'confidence' => 91.5,
                    'result' => 'DENIED',
                    'decision_reason' => 'Access Denied: Registered vehicle is marked INACTIVE / SUSPENDED.',
                    'created_at' => $now->copy()->subHours(2),
                ]);

                // Denied unregistered entry
                AccessLog::create([
                    'gate_id' => $mainGate?->id,
                    'vehicle_id' => null,
                    'plate_number' => 'XYZ-9988',
                    'confidence' => 93.0,
                    'result' => 'DENIED',
                    'decision_reason' => 'Access Denied: Vehicle [XYZ-9988] is not registered in the system.',
                    'created_at' => $now->copy()->subHours(3),
                ]);

                // Review uncertain entry
                AccessLog::create([
                    'gate_id' => $mainGate?->id,
                    'vehicle_id' => null,
                    'plate_number' => 'AF?-???',
                    'confidence' => 48.2,
                    'result' => 'REVIEW',
                    'decision_reason' => 'Low recognition confidence (48.2%). Security operator review required.',
                    'created_at' => $now->copy()->subHours(4),
                ]);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Could not auto-seed dashboard data: " . $e->getMessage());
        }
    }
}
