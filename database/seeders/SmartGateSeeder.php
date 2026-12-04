<?php

namespace Database\Seeders;

use App\Models\AccessLog;
use App\Models\Gate;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SmartGateSeeder extends Seeder
{
    /**
     * Run the SmartGate database seeders.
     */
    public function run(): void
    {
        // 1. Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@smartgate.test'],
            [
                'name' => 'Tendai Admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
                'must_change_password' => true,
            ]
        );

        // Only require password change for newly seeded admin who has not changed it yet
        if (!$admin->wasRecentlyCreated && is_null($admin->password_changed_at)) {
            $admin->update(['must_change_password' => true]);
        }

        // 2. Gates
        $gateA = Gate::firstOrCreate(
            ['name' => 'Gate A - Main Entrance'],
            [
                'location' => 'Main Perimeter Gatehouse',
                'status' => 'online',
                'state' => 'closed',
                'hardware_ip' => null,
                'last_action' => 'System Boot Verified',
                'last_action_at' => now(),
            ]
        );

        $gateB = Gate::firstOrCreate(
            ['name' => 'Gate B - Loading Bay'],
            [
                'location' => 'South Delivery Terminal',
                'status' => 'online',
                'state' => 'closed',
                'hardware_ip' => null,
                'last_action' => 'Hardware Calibration',
                'last_action_at' => now(),
            ]
        );

        $gateC = Gate::firstOrCreate(
            ['name' => 'Gate C - Executive Wing'],
            [
                'location' => 'East Corporate Perimeter',
                'status' => 'offline',
                'state' => 'closed',
                'hardware_ip' => null,
                'last_action' => 'Offline Scheduled Maintenance',
                'last_action_at' => now()->subHours(2),
            ]
        );

        // 3. Vehicles
        $vehiclesData = [
            ['plate_number' => 'CAS-8821', 'owner_name' => 'Tendai Guduri', 'vehicle_type' => 'SUV', 'status' => 'active', 'notes' => 'Executive Director Pass - Parking Bay A1'],
            ['plate_number' => 'ABC-1234', 'owner_name' => 'Dr. Farai Moyo', 'vehicle_type' => 'Sedan', 'status' => 'active', 'notes' => 'Senior Medical Officer'],
            ['plate_number' => 'AEE-4521', 'owner_name' => 'Kudakwashe Shumba', 'vehicle_type' => 'Truck', 'status' => 'active', 'notes' => 'Heavy Logistics Transport'],
            ['plate_number' => 'AFB-9982', 'owner_name' => 'Grace Chidzero', 'vehicle_type' => 'Van', 'status' => 'active', 'notes' => 'Fleet Courier Service'],
            ['plate_number' => 'BBR-3301', 'owner_name' => 'Tinashe Ncube', 'vehicle_type' => 'Sedan', 'status' => 'inactive', 'notes' => 'Suspended: Pending Security Clearance'],
            ['plate_number' => 'CAS-9900', 'owner_name' => 'Apex Logistics Corp', 'vehicle_type' => 'Truck', 'status' => 'active', 'notes' => 'Authorized Vendor - Loading Bay B'],
            ['plate_number' => 'GR-4451', 'owner_name' => 'Nyasha Sithole', 'vehicle_type' => 'Motorcycle', 'status' => 'active', 'notes' => 'Technical Support Courier'],
            ['plate_number' => 'SUS-0001', 'owner_name' => 'Restricted Account #402', 'vehicle_type' => 'Sedan', 'status' => 'inactive', 'notes' => 'Prohibited from entering grounds'],
        ];

        foreach ($vehiclesData as $data) {
            Vehicle::firstOrCreate(['plate_number' => $data['plate_number']], $data);
        }

        // 4. Access Logs (History spanning recent days for graphs & reports)
        if (AccessLog::count() < 10) {
            $vCAS = Vehicle::where('plate_number', 'CAS-8821')->first();
            $vABC = Vehicle::where('plate_number', 'ABC-1234')->first();
            $vAEE = Vehicle::where('plate_number', 'AEE-4521')->first();
            $vBBR = Vehicle::where('plate_number', 'BBR-3301')->first();
            $vSUS = Vehicle::where('plate_number', 'SUS-0001')->first();

            $samples = [
                // Today
                ['gate' => $gateA, 'v' => $vCAS, 'plate' => 'CAS-8821', 'conf' => 97.4, 'res' => 'GRANTED', 'reason' => 'Authorized Access: Active registered vehicle (Tendai Guduri / SUV).', 'sub_m' => 15],
                ['gate' => $gateB, 'v' => $vAEE, 'plate' => 'AEE-4521', 'conf' => 95.8, 'res' => 'GRANTED', 'reason' => 'Authorized Access: Active registered vehicle (Kudakwashe Shumba / Truck).', 'sub_m' => 45],
                ['gate' => $gateA, 'v' => $vBBR, 'plate' => 'BBR-3301', 'conf' => 93.2, 'res' => 'DENIED', 'reason' => 'Access Denied: Registered vehicle is marked INACTIVE / SUSPENDED.', 'sub_m' => 120],
                ['gate' => $gateA, 'v' => null, 'plate' => 'XYZ-9988', 'conf' => 92.0, 'res' => 'DENIED', 'reason' => 'Access Denied: Vehicle [XYZ-9988] is not registered in the system.', 'sub_m' => 180],
                ['gate' => $gateA, 'v' => null, 'plate' => 'AF?-???', 'conf' => 44.5, 'res' => 'REVIEW', 'reason' => 'Low recognition confidence (44.5%). Security operator review required.', 'sub_m' => 240],

                // Yesterday
                ['gate' => $gateA, 'v' => $vABC, 'plate' => 'ABC-1234', 'conf' => 96.1, 'res' => 'GRANTED', 'reason' => 'Authorized Access: Active registered vehicle (Dr. Farai Moyo / Sedan).', 'sub_m' => 1440 + 30],
                ['gate' => $gateA, 'v' => $vCAS, 'plate' => 'CAS-8821', 'conf' => 98.0, 'res' => 'GRANTED', 'reason' => 'Authorized Access: Active registered vehicle (Tendai Guduri / SUV).', 'sub_m' => 1440 + 120],
                ['gate' => $gateB, 'v' => null, 'plate' => 'UNREG-77', 'conf' => 88.5, 'res' => 'DENIED', 'reason' => 'Access Denied: Vehicle is not registered.', 'sub_m' => 1440 + 300],

                // 2 days ago
                ['gate' => $gateA, 'v' => $vCAS, 'plate' => 'CAS-8821', 'conf' => 96.5, 'res' => 'GRANTED', 'reason' => 'Authorized Access: Active registered vehicle.', 'sub_m' => 2880 + 100],
                ['gate' => $gateA, 'v' => $vSUS, 'plate' => 'SUS-0001', 'conf' => 94.0, 'res' => 'DENIED', 'reason' => 'Access Denied: Registered vehicle is marked INACTIVE / SUSPENDED.', 'sub_m' => 2880 + 200],

                // 3 days ago
                ['gate' => $gateA, 'v' => $vABC, 'plate' => 'ABC-1234', 'conf' => 95.2, 'res' => 'GRANTED', 'reason' => 'Authorized Access: Active registered vehicle.', 'sub_m' => 4320 + 50],
                ['gate' => $gateB, 'v' => $vAEE, 'plate' => 'AEE-4521', 'conf' => 96.0, 'res' => 'GRANTED', 'reason' => 'Authorized Access: Active registered vehicle.', 'sub_m' => 4320 + 180],
            ];

            foreach ($samples as $s) {
                AccessLog::create([
                    'gate_id' => $s['gate']->id,
                    'vehicle_id' => $s['v']?->id,
                    'plate_number' => $s['plate'],
                    'confidence' => $s['conf'],
                    'result' => $s['res'],
                    'decision_reason' => $s['reason'],
                    'created_at' => Carbon::now()->subMinutes($s['sub_m']),
                    'updated_at' => Carbon::now()->subMinutes($s['sub_m']),
                ]);
            }
        }
    }
}
