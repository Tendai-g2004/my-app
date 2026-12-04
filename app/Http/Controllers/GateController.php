<?php

namespace App\Http\Controllers;

use App\Models\Gate;
use App\Services\GateHardwareService;
use Illuminate\Http\Request;

class GateController extends Controller
{
    protected GateHardwareService $hardwareService;

    public function __construct(GateHardwareService $hardwareService)
    {
        $this->hardwareService = $hardwareService;
    }

    /**
     * Display a listing of gates with statuses and controls.
     */
    public function index()
    {
        $gates = Gate::withCount('accessLogs')->orderBy('id', 'asc')->get();

        $onlineCount = $gates->where('status', 'online')->count();
        $offlineCount = $gates->where('status', 'offline')->count();
        $openCount = $gates->where('state', 'opened')->count();

        return view('gates.index', compact('gates', 'onlineCount', 'offlineCount', 'openCount'));
    }

    /**
     * Show the form for creating a new gate.
     */
    public function create()
    {
        return view('gates.create');
    }

    /**
     * Store a newly created gate in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'status' => 'required|in:online,offline',
            'hardware_ip' => 'nullable|string|max:100',
            'hardware_port' => 'nullable|integer|min:1|max:65535',
            'hardware_token' => 'nullable|string|max:255',
        ]);

        $validated['state'] = 'closed';
        $validated['last_action'] = 'Gate Initialized';
        $validated['last_action_at'] = now();

        $gate = Gate::create($validated);

        return redirect()->route('gates.index')
            ->with('success', "Gate [{$gate->name}] has been created successfully.");
    }

    /**
     * Show the form for editing the specified gate.
     */
    public function edit(Gate $gate)
    {
        return view('gates.edit', compact('gate'));
    }

    /**
     * Update the specified gate in storage.
     */
    public function update(Request $request, Gate $gate)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'status' => 'required|in:online,offline',
            'hardware_ip' => 'nullable|string|max:100',
            'hardware_port' => 'nullable|integer|min:1|max:65535',
            'hardware_token' => 'nullable|string|max:255',
        ]);

        $gate->update($validated);

        return redirect()->route('gates.index')
            ->with('success', "Configuration for [{$gate->name}] updated successfully.");
    }

    /**
     * Open the gate barrier.
     */
    public function open(Request $request, Gate $gate)
    {
        $result = $this->hardwareService->openBarrier($gate, 'MANUAL_OPERATOR');

        if ($request->wantsJson()) {
            return response()->json($result);
        }

        if ($result['connected']) {
            return back()->with('success', $result['message']);
        } else {
            return back()->with('warning', $result['message']);
        }
    }

    /**
     * Close the gate barrier.
     */
    public function close(Request $request, Gate $gate)
    {
        $result = $this->hardwareService->closeBarrier($gate, 'MANUAL_OPERATOR');

        if ($request->wantsJson()) {
            return response()->json($result);
        }

        if ($result['connected']) {
            return back()->with('success', $result['message']);
        } else {
            return back()->with('warning', $result['message']);
        }
    }

    /**
     * Toggle Gate Status (Online <-> Offline).
     */
    public function toggleStatus(Request $request, Gate $gate)
    {
        $newStatus = $gate->status === 'online' ? 'offline' : 'online';
        $gate->update([
            'status' => $newStatus,
            'last_action' => "Status toggled to {$newStatus}",
            'last_action_at' => now(),
        ]);

        $msg = "Gate [{$gate->name}] is now " . strtoupper($newStatus) . ".";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'message' => $msg,
            ]);
        }

        return back()->with('info', $msg);
    }

    /**
     * Remove the specified gate from storage.
     */
    public function destroy(Gate $gate)
    {
        $name = $gate->name;
        $gate->delete();

        return redirect()->route('gates.index')
            ->with('info', "Gate [{$name}] removed from system.");
    }
}
