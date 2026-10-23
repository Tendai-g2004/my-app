
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Vehicle;

// Test the API
Route::get('/test', function () {
    return response()->json([
        'message' => 'SmartGate API is working!'
    ]);
});

// Register a vehicle
Route::post('/vehicles', function (Request $request) {
    $validated = $request->validate([
        'plate_number' => 'required|string|max:255|unique:vehicles,plate_number',
        'owner_name' => 'required|string|max:255',
        'vehicle_type' => 'nullable|string|max:255',
    ]);

    $vehicle = Vehicle::create($validated);

    return response()->json([
        'message' => 'Vehicle registered successfully.',
        'vehicle' => $vehicle,
    ], 201);
});

// Retrieve all registered vehicles
Route::get('/vehicles', function () {
    return response()->json(
        Vehicle::all()
    );
});
