<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PlateRecognizerService
{
    protected ?string $apiToken;
    protected string $apiUrl;
    protected float $threshold;
    protected ?string $regions;

    public function __construct()
    {
        $this->apiToken = config('services.plate_recognizer.api_token') ?: env('PLATE_RECOGNIZER_API_TOKEN');
        $this->apiUrl = config('services.plate_recognizer.api_url') ?: env('PLATE_RECOGNIZER_URL', 'https://api.platerecognizer.com/v1/plate-reader/');
        $this->threshold = (float) (config('services.plate_recognizer.confidence_threshold') ?: env('SMARTGATE_CONFIDENCE_THRESHOLD', 60));

        // Optional country/region hint, e.g. PLATE_RECOGNIZER_REGIONS=zw
        // Left empty by default so no region value is sent to the API.
        $this->regions = trim((string) (config('services.plate_recognizer.regions') ?: env('PLATE_RECOGNIZER_REGIONS', ''))) ?: null;
    }

    /**
     * Recognize license plate from an uploaded file or file path using the Plate Recognizer API.
     *
     * Never silently substitutes simulated results for genuine AI detection.
     *
     * @param UploadedFile|string $file
     * @return array
     */
    public function recognize($file): array
    {
        if (empty($this->apiToken)) {
            return [
                'success' => false,
                'status' => 'api_unconfigured',
                'error_type' => 'unconfigured',
                'http_status' => null,
                'plate' => null,
                'confidence' => 0.0,
                'vehicle_type' => null,
                'is_mock' => false,
                'raw' => null,
                'message' => 'Plate Recognizer API token is not configured. Set PLATE_RECOGNIZER_API_TOKEN in .env to enable live AI recognition.',
            ];
        }

        return $this->callPlateRecognizerApi($file);
    }

    /**
     * Call the live Plate Recognizer cloud API.
     */
    protected function callPlateRecognizerApi($file): array
    {
        try {
            $filePath = $file instanceof UploadedFile ? $file->getRealPath() : $file;
            $fileName = $file instanceof UploadedFile ? $file->getClientOriginalName() : basename((string) $file);

            if (empty($filePath) || !is_readable($filePath)) {
                return [
                    'success' => false,
                    'status' => 'invalid_image',
                    'error_type' => 'invalid_image',
                    'http_status' => null,
                    'plate' => null,
                    'confidence' => 0.0,
                    'vehicle_type' => null,
                    'is_mock' => false,
                    'raw' => null,
                    'message' => 'Captured camera image file could not be read for analysis.',
                ];
            }

            $fileContent = file_get_contents($filePath);

            $formFields = [];
            if (!empty($this->regions)) {
                $formFields['regions'] = $this->regions;
            }

            $response = Http::timeout(15)
                ->withHeaders([
                    'Authorization' => 'Token ' . trim($this->apiToken),
                ])
                ->attach('upload', $fileContent, $fileName)
                ->post($this->apiUrl, $formFields);

            if ($response->successful()) {
                $data = $response->json() ?? [];
                $results = $data['results'] ?? [];

                if (!empty($results)) {
                    $firstResult = $results[0];
                    $plate = strtoupper(trim($firstResult['plate'] ?? ''));
                    $confidence = round(((float) ($firstResult['score'] ?? 0)) * 100, 2);
                    $vehicleType = $firstResult['vehicle']['type'] ?? null;

                    if (empty($plate)) {
                        return [
                            'success' => true,
                            'status' => 'no_plate',
                            'error_type' => null,
                            'http_status' => $response->status(),
                            'plate' => null,
                            'confidence' => 0.0,
                            'vehicle_type' => null,
                            'is_mock' => false,
                            'raw' => $data,
                            'message' => 'No plate detected',
                        ];
                    }

                    return [
                        'success' => true,
                        'status' => 'detected',
                        'error_type' => null,
                        'http_status' => $response->status(),
                        'plate' => $plate,
                        'confidence' => $confidence,
                        'vehicle_type' => $vehicleType,
                        'is_mock' => false,
                        'raw' => $data,
                        'message' => 'Plate recognized via Plate Recognizer API.',
                    ];
                }

                return [
                    'success' => true,
                    'status' => 'no_plate',
                    'error_type' => null,
                    'http_status' => $response->status(),
                    'plate' => null,
                    'confidence' => 0.0,
                    'vehicle_type' => null,
                    'is_mock' => false,
                    'raw' => $data,
                    'message' => 'No plate detected',
                ];
            }

            $httpStatus = $response->status();
            $detail = $this->extractErrorDetail($response);
            Log::error("Plate Recognizer API error ({$httpStatus}): " . $response->body());

            if (in_array($httpStatus, [401, 403], true)) {
                return [
                    'success' => false,
                    'status' => 'api_error',
                    'error_type' => 'auth',
                    'http_status' => $httpStatus,
                    'plate' => null,
                    'confidence' => 0.0,
                    'vehicle_type' => null,
                    'is_mock' => false,
                    'raw' => $response->json(),
                    'message' => "Plate Recognizer API authentication failed (HTTP {$httpStatus}). " . ($detail ?: 'Check your API token.'),
                ];
            }

            if ($httpStatus === 429) {
                return [
                    'success' => false,
                    'status' => 'api_error',
                    'error_type' => 'quota',
                    'http_status' => 429,
                    'plate' => null,
                    'confidence' => 0.0,
                    'vehicle_type' => null,
                    'is_mock' => false,
                    'raw' => $response->json(),
                    'message' => 'Plate Recognizer API quota or rate limit exceeded (HTTP 429). ' . ($detail ?: 'Please wait before retrying.'),
                ];
            }

            if ($httpStatus === 400) {
                return [
                    'success' => false,
                    'status' => 'api_error',
                    'error_type' => 'invalid_image',
                    'http_status' => 400,
                    'plate' => null,
                    'confidence' => 0.0,
                    'vehicle_type' => null,
                    'is_mock' => false,
                    'raw' => $response->json(),
                    'message' => 'Plate Recognizer rejected the request (HTTP 400). ' . ($detail ?: 'The image or request settings were not accepted.'),
                ];
            }

            return [
                'success' => false,
                'status' => 'api_error',
                'error_type' => 'unavailable',
                'http_status' => $httpStatus,
                'plate' => null,
                'confidence' => 0.0,
                'vehicle_type' => null,
                'is_mock' => false,
                'raw' => $response->json(),
                'message' => "Plate Recognizer API unavailable (HTTP {$httpStatus}). " . ($detail ?: 'Unexpected service response.'),
            ];
        } catch (ConnectionException $e) {
            Log::error('Plate Recognizer ConnectionException: ' . $e->getMessage());

            return [
                'success' => false,
                'status' => 'api_error',
                'error_type' => 'network',
                'http_status' => null,
                'plate' => null,
                'confidence' => 0.0,
                'vehicle_type' => null,
                'is_mock' => false,
                'raw' => null,
                'message' => 'Plate Recognizer API connection error: ' . $e->getMessage(),
            ];
        } catch (\Throwable $e) {
            Log::error('Plate Recognizer Exception: ' . $e->getMessage());

            return [
                'success' => false,
                'status' => 'api_error',
                'error_type' => 'unavailable',
                'http_status' => null,
                'plate' => null,
                'confidence' => 0.0,
                'vehicle_type' => null,
                'is_mock' => false,
                'raw' => null,
                'message' => 'Plate Recognizer API request failed: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Pull a readable error message out of an API error response.
     */
    protected function extractErrorDetail($response): string
    {
        $json = $response->json();

        if (is_array($json)) {
            foreach (['detail', 'error', 'message'] as $key) {
                if (!empty($json[$key]) && is_string($json[$key])) {
                    return $json[$key];
                }
            }

            $flat = json_encode($json, JSON_UNESCAPED_SLASHES);
            if (!empty($flat) && $flat !== '[]' && $flat !== '{}') {
                return mb_substr($flat, 0, 220);
            }
        }

        $body = trim(strip_tags((string) $response->body()));

        return $body !== '' ? mb_substr($body, 0, 220) : '';
    }

    /**
     * Explicit demo/simulation helper. Never used silently as real AI output
     * and must never trigger physical gate hardware.
     */
    public function simulateRecognition($file = null, ?string $plateOverride = null, ?float $confidenceOverride = null): array
    {
        $fileName = $file instanceof UploadedFile ? $file->getClientOriginalName() : basename((string) $file);
        $nameWithoutExt = pathinfo($fileName, PATHINFO_FILENAME);

        if (!empty($plateOverride)) {
            $plate = strtoupper(trim($plateOverride));
        } elseif (!empty($nameWithoutExt) && preg_match('/[A-Z0-9]{3,8}/i', $nameWithoutExt, $matches)) {
            $plate = strtoupper($matches[0]);
        } else {
            $plate = 'CAS-8821';
        }

        $confidence = $confidenceOverride ?? 94.5;

        return [
            'success' => true,
            'status' => 'simulated',
            'error_type' => null,
            'http_status' => null,
            'plate' => $plate,
            'confidence' => $confidence,
            'vehicle_type' => 'Sedan',
            'is_mock' => true,
            'raw' => ['simulated' => true, 'source_file' => $fileName ?: null],
            'message' => 'Simulated Demo Recognition (not genuine Plate Recognizer AI detection).',
        ];
    }

    public function getConfidenceThreshold(): float
    {
        return $this->threshold;
    }
}