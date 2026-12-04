@extends('layouts.app')

@section('title', 'Vehicle Management')
@section('page-title', 'Authorized Vehicles Directory')

@section('content')
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <!-- Metric summary chips -->
    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 16px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-car" style="color: #2563eb;"></i>
            <span style="font-size: 13px; color: #64748b;">Total:</span>
            <strong style="font-size: 14px; color: #0f172a;">{{ $totalVehicles }}</strong>
        </div>
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 16px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-check" style="color: #10b981;"></i>
            <span style="font-size: 13px; color: #64748b;">Active:</span>
            <strong style="font-size: 14px; color: #10b981;">{{ $activeVehicles }}</strong>
        </div>
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 16px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-xmark" style="color: #ef4444;"></i>
            <span style="font-size: 13px; color: #64748b;">Inactive:</span>
            <strong style="font-size: 14px; color: #ef4444;">{{ $inactiveVehicles }}</strong>
        </div>
    </div>

    <!-- Action Button -->
    <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i>
        <span>Register Vehicle</span>
    </a>
</div>

<!-- Search & Filters Bar -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 16px 20px;">
        <form action="{{ route('vehicles.index') }}" method="GET" style="display: flex; gap: 14px; flex-wrap: wrap; align-items: center;">
            <!-- Search input -->
            <div style="flex-grow: 1; min-width: 220px; position: relative;">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by registration plate or owner name..." style="padding-left: 38px;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 13px; color: #94a3b8; font-size: 13px;"></i>
            </div>

            <!-- Status filter -->
            <div style="min-width: 140px;">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <!-- Type filter -->
            <div style="min-width: 140px;">
                <select name="type" class="form-select">
                    <option value="">All Vehicle Types</option>
                    @foreach($vehicleTypes as $type)
                        <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter submit & reset -->
            <button type="submit" class="btn btn-secondary">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
            @if(request()->hasAny(['search', 'status', 'type']))
                <a href="{{ route('vehicles.index') }}" class="btn btn-secondary" title="Clear Filters">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            @endif
        </form>
    </div>
</div>

<!-- Vehicles Table Card -->
<div class="card">
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="sg-table">
                <thead>
                    <tr>
                        <th>Registration Plate</th>
                        <th>Owner / Entity</th>
                        <th>Type</th>
                        <th>Access Status</th>
                        <th>Registered Date</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $vehicle)
                        <tr>
                            <td>
                                <span class="plate-badge">{{ $vehicle->plate_number }}</span>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #0f172a;">{{ $vehicle->owner_name }}</div>
                                @if($vehicle->notes)
                                    <div style="font-size: 11px; color: #64748b;">{{ Str::limit($vehicle->notes, 35) }}</div>
                                @endif
                            </td>
                            <td>
                                <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: #475569;">
                                    @if(in_array(strtolower($vehicle->vehicle_type), ['suv', 'truck']))
                                        <i class="fa-solid fa-truck-pickup" style="color: #64748b;"></i>
                                    @elseif(strtolower($vehicle->vehicle_type) === 'motorcycle')
                                        <i class="fa-solid fa-motorcycle" style="color: #64748b;"></i>
                                    @elseif(strtolower($vehicle->vehicle_type) === 'van')
                                        <i class="fa-solid fa-van-shuttle" style="color: #64748b;"></i>
                                    @else
                                        <i class="fa-solid fa-car-side" style="color: #64748b;"></i>
                                    @endif
                                    {{ $vehicle->vehicle_type ?: 'Standard' }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('vehicles.toggle-status', $vehicle) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" style="background: none; border: none; cursor: pointer; padding: 0;" title="Click to toggle status">
                                        @if($vehicle->isActive())
                                            <span class="badge badge-active">
                                                <i class="fa-solid fa-circle" style="font-size:6px;"></i> ACTIVE
                                            </span>
                                        @else
                                            <span class="badge badge-inactive">
                                                <i class="fa-solid fa-circle" style="font-size:6px;"></i> INACTIVE
                                            </span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td style="font-size: 13px; color: #64748b;">
                                {{ $vehicle->created_at->format('M d, Y') }}
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 8px;">
                                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-secondary btn-sm" title="Edit Vehicle">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" onsubmit="return confirm('Delete vehicle [{{ $vehicle->plate_number }}] permanently?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-secondary btn-sm" style="color: #ef4444;" title="Delete Vehicle">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #94a3b8; padding: 40px 20px;">
                                <i class="fa-solid fa-car" style="font-size: 32px; margin-bottom: 12px; color: #cbd5e1;"></i>
                                <p style="font-size: 15px; font-weight: 500; color: #64748b;">No registered vehicles matched your filter.</p>
                                <a href="{{ route('vehicles.create') }}" class="btn btn-primary btn-sm" style="margin-top: 14px;">
                                    Register New Vehicle
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($vehicles->hasPages())
            <div style="padding: 16px 20px; border-top: 1px solid #e2e8f0;">
                {{ $vehicles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
