<?php

namespace App\Services;

use App\Models\AccessLog;
use App\Models\Gate;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Log;

class AccessControlService
{
    protected GateHardwareService $hardwareService;
    protected float $confidenceThreshold;

    public function __construct(GateHardwareService $hardwareService)
    {
        $this->hardwareService = $hardwareService;
        $this->confidenceThreshold = (float) (config('services.plate_recognizer.confidence_threshold') ?: env('SMARTGATE_CONFIDENCE_THRESHOLD', 60));
    }

    /**
     * Evaluate vehicle access based on recognition results.
     *
     * Rules:
     * - Registered and active vehicle = GRANTED
     * - Registered but inactive vehicle = DENIED
     * - Unregistered vehicle = DENIED
     * - Uncertain recognition = REVIEW
     *
     * @param string $plateNumber
     * @param float $confidence
     * @param Gate|null $gate
     * @param string|null $snapshotPath
     * @param string|null $operatorNotes
     * @return array
     */
    public function evaluateAccess(
        string $plateNumber,
        float $confidence,
        ?Gate $gate = null,
        ?string $snapshotPath = null,
        ?string $operatorNotes = null,
        bool $allowHardwareTrigger = true
    ): array {
        $normalizedPlate = strtoupper(trim($plateNumber));
        $cleanPlate = preg_replace('/[^A-Z0-9]/i', '', $normalizedPlate);

        // 1. Check for uncertain / low confidence recognition
        if ($confidence < $this->confidenceThreshold || empty($cleanPlate)) {
            $result = 'REVIEW';
            $reason = "Low recognition confidence ({$confidence}%). Security operator review required.";
            $vehicle = null;
        } else {
            // 2. Query vehicles database
            // Attempt exact match first
            $vehicle = Vehicle::where('plate_number', $normalizedPlate)->first();

            // Fallback: match stripped plate (e.g. "ABC-1234" vs "ABC 1234" vs "ABC1234")
            if (!$vehicle) {
                $vehicle = Vehicle::all()->first(function ($v) use ($cleanPlate) {
                    return preg_replace('/[^A-Z0-9]/i', '', $v->plate_number) === $cleanPlate;
                });
            }

            // 3. Determine decision based on vehicle existence and active status
            if ($vehicle) {
                if ($vehicle->isActive()) {
                    $result = 'GRANTED';
                    $reason = "Authorized Access: Active registered vehicle ({$vehicle->owner_name} / {$vehicle->vehicle_type}).";
                } else {
                    $result = 'DENIED';
                    $reason = "Access Denied: Registered vehicle is marked INACTIVE / SUSPENDED.";
                }
            } else {
                $result = 'DENIED';
                $reason = "Access Denied: Vehicle [{$normalizedPlate}] is not registered in the system.";
            }
        }

        // 4. Default to first gate if not provided
        if (!$gate) {
            $gate = Gate::first() ?? Gate::create([
                'name' => 'Main Gate',
                'location' => 'Main Entrance',
                'status' => 'online',
                'state' => 'closed',
            ]);
        }

        // 5. Create Access Log entry
        $accessLog = AccessLog::create([
            'gate_id' => $gate->id,
            'vehicle_id' => $vehicle?->id,
            'plate_number' => $normalizedPlate ?: 'UNKNOWN',
            'confidence' => $confidence,
            'result' => $result,
            'decision_reason' => $reason,
            'snapshot_path' => $snapshotPath,
            'operator_notes' => $operatorNotes,
        ]);

        // 6. Hardware Barrier Trigger (ONLY when real recognition is GRANTED, hardware allowed, and gate is online)
        $hardwareResult = [
            'dispatched' => false,
            'message' => 'No hardware action taken.',
        ];

        if ($result === 'GRANTED' && !$allowHardwareTrigger) {
            $hardwareResult = [
                'dispatched' => false,
                'message' => 'Demo/simulated mode: barrier hardware trigger disabled for safety.',
            ];
        } elseif ($result === 'GRANTED' && !$gate->isOnline()) {
            $hardwareResult = [
                'dispatched' => false,
                'message' => "Gate [{$gate->name}] is offline. Barrier not triggered.",
            ];
        } elseif ($allowHardwareTrigger && $result === 'GRANTED' && $gate->isOnline()) {
            $dispatch = $this->hardwareService->openBarrier($gate, 'ALPR_ACCESS_GRANTED');
            $hardwareResult = [
                'dispatched' => $dispatch['connected'],
                'gate_state' => $dispatch['gate_state'] ?? $gate->state,
                'message' => $dispatch['message'],
            ];
        }

        return [
            'result' => $result,
            'decision_reason' => $reason,
            'plate_number' => $normalizedPlate,
            'confidence' => $confidence,
            'confidence_threshold' => $this->confidenceThreshold,
            'vehicle' => $vehicle,
            'gate' => $gate,
            'access_log' => $accessLog,
            'hardware' => $hardwareResult,
        ];
    }
}
