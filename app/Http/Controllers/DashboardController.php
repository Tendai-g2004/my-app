<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Gate;
use App\Models\AccessLog;

class DashboardController extends Controller
{
    public function index()
    {
        $vehicleCount = Vehicle::count();
        $gateCount = Gate::count();
        $accessCount = AccessLog::count();
        $deniedCount = AccessLog::where('result', 'DENIED')->count();

        return view('dashboard', compact(
            'vehicleCount',
            'gateCount',
            'accessCount',
            'deniedCount'
        ));
    }
}