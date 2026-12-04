<?php

namespace App\Services;

use App\Models\Gate;
use Illuminate\Support\Facades\Log;

class GateHardwareService
{
    /**
     * Dispatch an open command to the physical barrier controller.
     *
     * IMPORTANT: Per SmartGate architecture, do not falsely report hardware actions
     * as successful when no hardware is connected.
     *
     * @param Gate $gate
     * @param string $source e.g., 'AUTOMATED_ALPR', 'MANUAL_OPERATOR'
     * @return array
     */
    public function openBarrier(Gate $gate, string $source = 'AUTOMATED_ALPR'): array
    {
        // 1. Update gate state in software system
        $gate->update([
            'state' => 'opened',
            'last_action' => "Open command triggered by {$source}",
            'last_action_at' => now(),
        ]);

        // 2. Check if hardware IP/controller is configured
        if (empty($gate->hardware_ip)) {
            Log::info("Gate [{$gate->name}] barrier state set to OPEN in software. No physical hardware IP configured.");
            return [
                'success' => false,
                'connected' => false,
                'hardware_action' => 'NONE',
                'gate_state' => 'opened',
                'message' => "Physical hardware controller is not connected or configured for [{$gate->name}]. Gate state updated in software only.",
            ];
        }

        // 3. Attempt physical connection to controller (e.g. IP relay / TCP / HTTP barrier controller)
        $port = $gate->hardware_port ?: 80;
        $timeoutSeconds = 1.5;

        try {
            $connection = @fsockopen($gate->hardware_ip, $port, $errorCode, $errorMsg, $timeoutSeconds);

            if (is_resource($connection)) {
                // If controller supports basic relay pulse protocol:
                $command = "OPEN_BARRIER\r\n";
                if (!empty($gate->hardware_token)) {
                    $command = "AUTH {$gate->hardware_token}\r\nOPEN_BARRIER\r\n";
                }
                fwrite($connection, $command);
                fclose($connection);

                $gate->update(['is_hardware_connected' => true]);

                Log::info("Gate [{$gate->name}] hardware open command successfully transmitted to {$gate->hardware_ip}:{$port}");
                return [
                    'success' => true,
                    'connected' => true,
                    'hardware_action' => 'SIGNAL_SENT',
                    'gate_state' => 'opened',
                    'message' => "Hardware pulse sent successfully to barrier controller at {$gate->hardware_ip}:{$port}.",
                ];
            } else {
                $gate->update(['is_hardware_connected' => false]);
                Log::warning("Gate [{$gate->name}] hardware connection failed to {$gate->hardware_ip}:{$port}: {$errorMsg}");
                return [
                    'success' => false,
                    'connected' => false,
                    'hardware_action' => 'CONNECTION_FAILED',
                    'gate_state' => 'opened',
                    'message' => "Hardware controller at {$gate->hardware_ip}:{$port} is unreachable ({$errorMsg}). Gate opened in system only.",
                ];
            }
        } catch (\Throwable $e) {
            $gate->update(['is_hardware_connected' => false]);
            Log::error("Gate [{$gate->name}] hardware error: " . $e->getMessage());
            return [
                'success' => false,
                'connected' => false,
                'hardware_action' => 'ERROR',
                'gate_state' => 'opened',
                'message' => "Hardware error communicating with barrier controller: " . $e->getMessage(),
            ];
        }
    }

    /**
     * Dispatch a close command to the barrier controller.
     */
    public function closeBarrier(Gate $gate, string $source = 'MANUAL_OPERATOR'): array
    {
        $gate->update([
            'state' => 'closed',
            'last_action' => "Close command triggered by {$source}",
            'last_action_at' => now(),
        ]);

        if (empty($gate->hardware_ip)) {
            return [
                'success' => false,
                'connected' => false,
                'hardware_action' => 'NONE',
                'gate_state' => 'closed',
                'message' => "Physical hardware controller is not connected for [{$gate->name}]. Gate state updated to CLOSED in software.",
            ];
        }

        $port = $gate->hardware_port ?: 80;
        $timeoutSeconds = 1.5;

        try {
            $connection = @fsockopen($gate->hardware_ip, $port, $errorCode, $errorMsg, $timeoutSeconds);

            if (is_resource($connection)) {
                $command = "CLOSE_BARRIER\r\n";
                if (!empty($gate->hardware_token)) {
                    $command = "AUTH {$gate->hardware_token}\r\nCLOSE_BARRIER\r\n";
                }
                fwrite($connection, $command);
                fclose($connection);

                $gate->update(['is_hardware_connected' => true]);

                return [
                    'success' => true,
                    'connected' => true,
                    'hardware_action' => 'SIGNAL_SENT',
                    'gate_state' => 'closed',
                    'message' => "Close signal sent successfully to hardware barrier at {$gate->hardware_ip}:{$port}.",
                ];
            } else {
                $gate->update(['is_hardware_connected' => false]);
                return [
                    'success' => false,
                    'connected' => false,
                    'hardware_action' => 'CONNECTION_FAILED',
                    'gate_state' => 'closed',
                    'message' => "Physical controller at {$gate->hardware_ip}:{$port} is offline. Barrier state marked CLOSED in system.",
                ];
            }
        } catch (\Throwable $e) {
            $gate->update(['is_hardware_connected' => false]);
            return [
                'success' => false,
                'connected' => false,
                'hardware_action' => 'ERROR',
                'gate_state' => 'closed',
                'message' => "Hardware error: " . $e->getMessage(),
            ];
        }
    }
}
