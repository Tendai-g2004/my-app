<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Vehicle;
use App\Models\Gate;
use App\Models\AccessLog;
use App\Services\PlateRecognizerService;
use App\Services\AccessControlService;
use App\Services\GateHardwareService;

/*
|--------------------------------------------------------------------------
| SmartGate API Routes
|--------------------------------------------------------------------------
*/

// Public Health Check Endpoint
Route::get('/test', function () {
    return response()->json([
        'message' => 'SmartGate API is working!',
        'status' => 'online',
        'timestamp' => now()->toIso8601String(),
    ]);
});

// Protected API Endpoints (Requires Active Web Session or valid X-API-KEY / Bearer token)
Route::middleware('auth.api')->group(function () {

    // Register a vehicle
    Route::post('/vehicles', function (Request $request) {
        $validated = $request->validate([
            'plate_number' => 'required|string|max:255|unique:vehicles,plate_number',
            'owner_name' => 'required|string|max:255',
            'vehicle_type' => 'nullable|string|max:255',
            'status' => 'nullable|in:active,inactive',
        ]);

        if (!isset($validated['status'])) {
            $validated['status'] = 'active';
        }

        $vehicle = Vehicle::create($validated);

        return response()->json([
            'message' => 'Vehicle registered successfully.',
            'vehicle' => $vehicle,
        ], 201);
    });

    // Retrieve all registered vehicles
    Route::get('/vehicles', function () {
        return response()->json(Vehicle::all());
    });

    // Vehicle single lookup
    Route::get('/vehicles/{vehicle}', function (Vehicle $vehicle) {
        return response()->json($vehicle);
    });

    // Toggle vehicle status
    Route::post('/vehicles/{vehicle}/toggle-status', function (Vehicle $vehicle) {
        $newStatus = $vehicle->status === 'active' ? 'inactive' : 'active';
        $vehicle->update(['status' => $newStatus]);
        return response()->json([
            'message' => "Vehicle status updated to {$newStatus}.",
            'vehicle' => $vehicle,
        ]);
    });

    // Gate endpoints
    Route::get('/gates', function () {
        return response()->json(Gate::all());
    });

    Route::post('/gates/{gate}/open', function (Gate $gate, GateHardwareService $service) {
        $result = $service->openBarrier($gate, 'API_TRIGGER');
        return response()->json($result);
    });

    Route::post('/gates/{gate}/close', function (Gate $gate, GateHardwareService $service) {
        $result = $service->closeBarrier($gate, 'API_TRIGGER');
        return response()->json($result);
    });

    // AI Plate Recognition & Access Decision API
    Route::post('/recognition/evaluate', function (
        Request $request,
        PlateRecognizerService $plateService,
        AccessControlService $accessService
    ) {
        $request->validate([
            'plate_number' => 'required|string',
            'confidence' => 'nullable|numeric',
            'gate_id' => 'nullable|exists:gates,id',
        ]);

        $gate = $request->filled('gate_id') ? Gate::find($request->gate_id) : Gate::first();
        $confidence = $request->input('confidence', 95.0);

        $decision = $accessService->evaluateAccess(
            plateNumber: $request->plate_number,
            confidence: (float) $confidence,
            gate: $gate,
            snapshotPath: null,
            operatorNotes: 'API Evaluation Request'
        );

        return response()->json($decision);
    });

    // Access logs API
    Route::get('/access-logs', function (Request $request) {
        $query = AccessLog::with(['vehicle', 'gate'])->latest();

        if ($request->filled('result')) {
            $query->where('result', strtoupper($request->result));
        }

        return response()->json($query->paginate(20));
    });
});
