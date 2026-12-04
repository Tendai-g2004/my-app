<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\Gate;
use Illuminate\Http\Request;

class AccessLogController extends Controller
{
    /**
     * Display a listing of access logs with search and multi-filtering.
     */
    public function index(Request $request)
    {
        $query = AccessLog::with(['vehicle', 'gate']);

        // Search plate or owner
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('plate_number', 'like', "%{$search}%")
                  ->orWhereHas('vehicle', function ($vq) use ($search) {
                      $vq->where('owner_name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by Result (GRANTED, DENIED, REVIEW)
        if ($request->filled('result')) {
            $query->where('result', strtoupper($request->result));
        }

        // Filter by Gate
        if ($request->filled('gate_id')) {
            $query->where('gate_id', $request->gate_id);
        }

        // Date Range Filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $logs = $query->latest()->paginate(15)->withQueryString();

        $gates = Gate::orderBy('name')->get();

        // Summary counters for filter chips
        $totalLogs = AccessLog::count();
        $totalGranted = AccessLog::where('result', 'GRANTED')->count();
        $totalDenied = AccessLog::where('result', 'DENIED')->count();
        $totalReview = AccessLog::where('result', 'REVIEW')->count();

        return view('logs.index', compact(
            'logs',
            'gates',
            'totalLogs',
            'totalGranted',
            'totalDenied',
            'totalReview'
        ));
    }

    /**
     * Display single log details (JSON or view).
     */
    public function show(AccessLog $accessLog)
    {
        $accessLog->load(['vehicle', 'gate']);

        return response()->json([
            'log' => $accessLog,
            'vehicle' => $accessLog->vehicle,
            'gate' => $accessLog->gate,
            'formatted_time' => $accessLog->created_at->format('M d, Y - H:i:s'),
            'relative_time' => $accessLog->created_at->diffForHumans(),
        ]);
    }

    /**
     * Update operator notes on an access log.
     */
    public function updateNotes(Request $request, AccessLog $accessLog)
    {
        $request->validate([
            'operator_notes' => 'nullable|string|max:1000',
        ]);

        $accessLog->update([
            'operator_notes' => $request->operator_notes,
        ]);

        return back()->with('success', 'Operator notes saved for log #' . $accessLog->id);
    }
}
