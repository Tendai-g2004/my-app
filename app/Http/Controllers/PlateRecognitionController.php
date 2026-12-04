<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\Gate;
use App\Models\Vehicle;
use App\Services\AccessControlService;
use App\Services\PlateRecognizerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PlateRecognitionController extends Controller
{
    protected PlateRecognizerService $plateService;
    protected AccessControlService $accessService;

    public function __construct(
        PlateRecognizerService $plateService,
        AccessControlService $accessService
    ) {
        $this->plateService = $plateService;
        $this->accessService = $accessService;
    }

    /**
     * Display the AI Number Plate Recognition interface.
     */
    public function index()
    {
        $gates = Gate::where('status', 'online')->get();
        if ($gates->isEmpty()) {
            $gates = Gate::all();
        }

        $sampleVehicles = Vehicle::take(6)->get();

        return view('recognition.index', compact('gates', 'sampleVehicles'));
    }

    /**
     * Process plate recognition from uploaded image, live dashboard camera snapshot, or explicit demo input.
     */
    public function process(Request $request)
    {
        $request->validate([
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:10240',
            'image_base64' => 'nullable|string',
            'gate_id' => 'nullable|integer',
            'simulated_plate' => 'nullable|string|max:50',
            'simulated_confidence' => 'nullable|numeric|min:0|max:100',
        ]);

        $wantsJson = $request->wantsJson() || $request->ajax() || $request->expectsJson();

        $snapshotPath = null;
        $storedRelativePath = null;
        $isWebcamCapture = false;
        $isSimulated = false;
        $plate = null;
        $confidence = 0.0;
        $detectionNotice = null;

        // Mode A: Uploaded image file
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'plate_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $storedRelativePath = $file->storeAs('plates', $filename, 'public');
            $snapshotPath = 'storage/' . $storedRelativePath;

            $aiResult = $this->plateService->recognize($file);
            if (!($aiResult['success'] ?? false)) {
                return $this->handleRecognitionFailure($aiResult, $wantsJson, $storedRelativePath);
            }
            if (($aiResult['status'] ?? null) === 'no_plate' || empty($aiResult['plate'])) {
                return $this->handleNoPlateDetected($wantsJson, $storedRelativePath);
            }

            $plate = $aiResult['plate'];
            $confidence = (float) $aiResult['confidence'];
            $detectionNotice = $aiResult['message'] ?? null;
        }
        // Mode B: Base64 live webcam snapshot (Dashboard Live Camera Recording)
        elseif ($request->filled('image_base64')) {
            $isWebcamCapture = true;
            $rawData = $request->input('image_base64');

            if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/', $rawData, $typeMatch)) {
                return $this->errorResponse(
                    'invalid_image',
                    'Invalid camera snapshot format. Expected JPEG, PNG, or WEBP.',
                    422,
                    $wantsJson
                );
            }

            $encoded = substr($rawData, strpos($rawData, ',') + 1);
            $decoded = base64_decode($encoded, true);
            if ($decoded === false || strlen($decoded) < 100) {
                return $this->errorResponse(
                    'invalid_image',
                    'Captured camera frame was empty or corrupted.',
                    422,
                    $wantsJson
                );
            }

            $ext = strtolower($typeMatch[1]) === 'jpeg' ? 'jpg' : strtolower($typeMatch[1]);
            $filename = 'camera_' . time() . '_' . Str::random(8) . '.' . $ext;
            $storedRelativePath = 'plates/' . $filename;
            Storage::disk('public')->put($storedRelativePath, $decoded);
            $snapshotPath = 'storage/' . $storedRelativePath;
            $fullPath = storage_path('app/public/' . $storedRelativePath);

            $aiResult = $this->plateService->recognize($fullPath);

            if (!($aiResult['success'] ?? false)) {
                // Clean up temporary frame and fail safely without opening barrier
                $this->deleteSnapshot($storedRelativePath);
                return $this->handleRecognitionFailure($aiResult, $wantsJson);
            }

            if (($aiResult['status'] ?? null) === 'no_plate' || empty($aiResult['plate'])) {
                // Clean up empty-frame snapshot and avoid logging false decisions
                $this->deleteSnapshot($storedRelativePath);
                return $this->handleNoPlateDetected($wantsJson);
            }

            $plate = $aiResult['plate'];
            $confidence = (float) $aiResult['confidence'];
            $detectionNotice = $aiResult['message'] ?? null;
        }
        // Mode C: Explicit Demo / Simulated Recognition (strictly separated, never opens real hardware)
        elseif ($request->filled('simulated_plate')) {
            $isSimulated = true;
            $simResult = $this->plateService->simulateRecognition(
                null,
                $request->input('simulated_plate'),
                $request->filled('simulated_confidence') ? (float) $request->input('simulated_confidence') : 95.0
            );
            $plate = $simResult['plate'];
            $confidence = (float) $simResult['confidence'];
            $detectionNotice = '[DEMO SIMULATION] ' . $simResult['message'];
        } else {
            return $this->errorResponse(
                'missing_input',
                'Please provide a camera snapshot, image file, or plate input to analyze.',
                422,
                $wantsJson
            );
        }

        // Resolve target gate and verify against MySQL inside fail-safe DB boundary
        try {
            $gate = $request->filled('gate_id')
                ? Gate::find($request->input('gate_id'))
                : (Gate::where('status', 'online')->orderBy('id', 'asc')->first() ?? Gate::orderBy('id', 'asc')->first());

            if ($request->filled('gate_id') && !$gate) {
                $this->deleteSnapshot($isWebcamCapture ? $storedRelativePath : null);
                return $this->errorResponse(
                    'invalid_gate',
                    'Selected gate could not be found in the database.',
                    404,
                    $wantsJson
                );
            }

            $normalizedPlate = strtoupper(trim((string) $plate));
            $cleanPlate = preg_replace('/[^A-Z0-9]/i', '', $normalizedPlate);

            // Prevent duplicate capture processing within configured cooldown interval
            $cooldownSeconds = (int) config('services.plate_recognizer.duplicate_cooldown_seconds', 15);
            if (!$isSimulated && $cooldownSeconds > 0 && !empty($cleanPlate)) {
                $recentLog = $this->findRecentDuplicateLog($cleanPlate, $gate?->id, $cooldownSeconds);

                if ($recentLog) {
                    if ($isWebcamCapture) {
                        $this->deleteSnapshot($storedRelativePath);
                    }

                    if ($wantsJson) {
                        return response()->json([
                            'success' => true,
                            'detected' => true,
                            'status' => 'duplicate_suppressed',
                            'duplicate_suppressed' => true,
                            'cooldown_seconds' => $cooldownSeconds,
                            'is_simulated' => false,
                            'source_mode' => 'plate_recognizer_api',
                            'decision' => $recentLog->result,
                            'reason' => $recentLog->decision_reason,
                            'plate_number' => $recentLog->plate_number,
                            'confidence' => (float) $recentLog->confidence,
                            'confidence_threshold' => $this->plateService->getConfidenceThreshold(),
                            'snapshot_url' => $recentLog->snapshot_path ? asset($recentLog->snapshot_path) : null,
                            'vehicle' => $recentLog->vehicle,
                            'gate' => $recentLog->gate ?? $gate,
                            'hardware' => [
                                'dispatched' => false,
                                'message' => "Duplicate capture suppressed ({$cooldownSeconds}s cooldown active). Barrier not re-triggered.",
                            ],
                            'log_id' => $recentLog->id,
                            'notice' => "Duplicate capture ignored within {$cooldownSeconds}s cooldown window.",
                        ]);
                    }
                }
            }

            // Evaluate Access Control Decision Rules (hardware disabled for simulated/demo mode)
            $decision = $this->accessService->evaluateAccess(
                plateNumber: $normalizedPlate,
                confidence: $confidence,
                gate: $gate,
                snapshotPath: $snapshotPath,
                operatorNotes: $detectionNotice,
                allowHardwareTrigger: !$isSimulated
            );
        } catch (\Throwable $e) {
            Log::error('SmartGate Database/Verification Error during recognition: ' . $e->getMessage());

            if ($isWebcamCapture) {
                $this->deleteSnapshot($storedRelativePath);
            }

            return $this->errorResponse(
                'database_error',
                'Database verification failed. Access denied and gate barrier kept closed for safety.',
                500,
                $wantsJson,
                ['error_type' => 'database']
            );
        }

        if ($wantsJson) {
            return response()->json([
                'success' => true,
                'detected' => true,
                'status' => 'evaluated',
                'duplicate_suppressed' => false,
                'is_simulated' => $isSimulated,
                'source_mode' => $isSimulated ? 'demo_simulation' : 'plate_recognizer_api',
                'decision' => $decision['result'],
                'reason' => $decision['decision_reason'],
                'plate_number' => $decision['plate_number'],
                'confidence' => $decision['confidence'],
                'confidence_threshold' => $decision['confidence_threshold'] ?? $this->plateService->getConfidenceThreshold(),
                'snapshot_url' => $snapshotPath ? asset($snapshotPath) : null,
                'vehicle' => $decision['vehicle'],
                'gate' => $decision['gate'],
                'hardware' => $decision['hardware'],
                'log_id' => $decision['access_log']->id,
                'notice' => $detectionNotice,
            ]);
        }

        return redirect()->route('recognition.index')
            ->with('decision_result', $decision)
            ->with('notice', $detectionNotice);
    }

    /**
     * Find a recent access log matching the same normalized plate within the cooldown window.
     */
    protected function findRecentDuplicateLog(string $cleanPlate, ?int $gateId, int $cooldownSeconds): ?AccessLog
    {
        $cutoff = now()->subSeconds($cooldownSeconds);

        $query = AccessLog::with(['vehicle', 'gate'])
            ->where('created_at', '>=', $cutoff)
            ->latest();

        if ($gateId) {
            $query->where('gate_id', $gateId);
        }

        return $query->get()->first(function (AccessLog $log) use ($cleanPlate) {
            $loggedClean = preg_replace('/[^A-Z0-9]/i', '', strtoupper((string) $log->plate_number));
            return $loggedClean === $cleanPlate;
        });
    }

    /**
     * Handle Plate Recognizer API unavailability, auth, quota, or config failures safely.
     */
    protected function handleRecognitionFailure(array $aiResult, bool $wantsJson, ?string $cleanupPath = null)
    {
        if ($cleanupPath) {
            $this->deleteSnapshot($cleanupPath);
        }

        $status = $aiResult['status'] ?? 'api_error';
        $errorType = $aiResult['error_type'] ?? 'unavailable';
        $httpCode = match ($errorType) {
            'unconfigured' => 503,
            'auth' => ($aiResult['http_status'] ?? 401),
            'quota' => 429,
            'invalid_image' => 422,
            default => 502,
        };

        return $this->errorResponse(
            $status,
            $aiResult['message'] ?? 'Plate Recognizer service error.',
            $httpCode,
            $wantsJson,
            [
                'error_type' => $errorType,
                'http_status' => $aiResult['http_status'] ?? null,
            ]
        );
    }

    /**
     * Handle frames where Plate Recognizer succeeded and found no vehicle license plate.
     */
    protected function handleNoPlateDetected(bool $wantsJson, ?string $cleanupPath = null)
    {
        if ($cleanupPath) {
            $this->deleteSnapshot($cleanupPath);
        }

        if ($wantsJson) {
            return response()->json([
                'success' => true,
                'detected' => false,
                'status' => 'no_plate',
                'is_simulated' => false,
                'source_mode' => 'plate_recognizer_api',
                'plate_number' => null,
                'confidence' => 0.0,
                'decision' => null,
                'hardware' => [
                    'dispatched' => false,
                    'message' => 'No plate detected. Barrier unchanged.',
                ],
                'message' => 'No plate detected',
            ]);
        }

        return back()->with('warning', 'No license plate was detected in the submitted image.');
    }

    /**
     * Standardized fail-safe error response (never opens barrier).
     */
    protected function errorResponse(
        string $status,
        string $message,
        int $httpStatus,
        bool $wantsJson,
        array $extra = []
    ) {
        if ($wantsJson) {
            return response()->json(array_merge([
                'success' => false,
                'detected' => false,
                'status' => $status,
                'is_simulated' => false,
                'message' => $message,
                'hardware' => [
                    'dispatched' => false,
                    'message' => 'Fail-safe: gate barrier not triggered.',
                ],
            ], $extra), $httpStatus);
        }

        return back()->withErrors(['image' => $message]);
    }

    /**
     * Remove temporary snapshot files when no access decision was logged.
     */
    protected function deleteSnapshot(?string $relativePath): void
    {
        if (!empty($relativePath) && Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}
