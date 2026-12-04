<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    /**
     * Display a paginated listing of vehicles with search and filters.
     */
    public function index(Request $request)
    {
        $query = Vehicle::query();

        // Search by plate number or owner name
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('plate_number', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%");
            });
        }

        // Filter by Status (active / inactive)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by Vehicle Type (Sedan, SUV, etc.)
        if ($request->filled('type')) {
            $query->where('vehicle_type', $request->type);
        }

        $vehicles = $query->latest()->paginate(10)->withQueryString();

        $vehicleTypes = ['Sedan', 'SUV', 'Truck', 'Van', 'Bus', 'Motorcycle', 'Other'];

        // Aggregate statistics for the vehicle management header
        $totalVehicles = Vehicle::count();
        $activeVehicles = Vehicle::where('status', 'active')->count();
        $inactiveVehicles = Vehicle::where('status', 'inactive')->count();

        return view('vehicles.index', compact(
            'vehicles',
            'vehicleTypes',
            'totalVehicles',
            'activeVehicles',
            'inactiveVehicles'
        ));
    }

    /**
     * Show the form for creating a new vehicle.
     */
    public function create()
    {
        $vehicleTypes = ['Sedan', 'SUV', 'Truck', 'Van', 'Bus', 'Motorcycle', 'Other'];
        return view('vehicles.create', compact('vehicleTypes'));
    }

    /**
     * Store a newly created vehicle in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'plate_number' => ['required', 'string', 'max:255', 'unique:vehicles,plate_number'],
            'owner_name' => ['required', 'string', 'max:255'],
            'vehicle_type' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $vehicle = Vehicle::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Vehicle [{$vehicle->plate_number}] registered successfully.",
                'vehicle' => $vehicle,
            ], 201);
        }

        return redirect()->route('vehicles.index')
            ->with('success', "Vehicle [{$vehicle->plate_number}] has been successfully registered.");
    }

    /**
     * Show the form for editing the specified vehicle.
     */
    public function edit(Vehicle $vehicle)
    {
        $vehicleTypes = ['Sedan', 'SUV', 'Truck', 'Van', 'Bus', 'Motorcycle', 'Other'];
        return view('vehicles.edit', compact('vehicle', 'vehicleTypes'));
    }

    /**
     * Update the specified vehicle in storage.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'plate_number' => ['required', 'string', 'max:255', Rule::unique('vehicles', 'plate_number')->ignore($vehicle->id)],
            'owner_name' => ['required', 'string', 'max:255'],
            'vehicle_type' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $vehicle->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Vehicle [{$vehicle->plate_number}] updated successfully.",
                'vehicle' => $vehicle,
            ]);
        }

        return redirect()->route('vehicles.index')
            ->with('success', "Vehicle [{$vehicle->plate_number}] records updated successfully.");
    }

    /**
     * Toggle vehicle status (Active <-> Inactive).
     */
    public function toggleStatus(Request $request, Vehicle $vehicle)
    {
        $newStatus = $vehicle->status === 'active' ? 'inactive' : 'active';
        $vehicle->update(['status' => $newStatus]);

        $message = "Vehicle [{$vehicle->plate_number}] status changed to " . strtoupper($newStatus) . ".";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'message' => $message,
            ]);
        }

        return back()->with('info', $message);
    }

    /**
     * Remove the specified vehicle from storage.
     */
    public function destroy(Request $request, Vehicle $vehicle)
    {
        $plate = $vehicle->plate_number;
        $vehicle->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Vehicle [{$plate}] removed from system.",
            ]);
        }

        return redirect()->route('vehicles.index')
            ->with('info', "Vehicle [{$plate}] has been successfully deleted.");
    }
}
