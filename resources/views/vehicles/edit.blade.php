@extends('layouts.app')

@section('title', 'Edit Vehicle ' . $vehicle->plate_number)
@section('page-title', 'Edit Vehicle Record')

@section('content')
<div style="max-width: 680px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-pen-to-square" style="color: #2563eb;"></i>
                <span>Edit Vehicle [{{ $vehicle->plate_number }}]</span>
            </div>
            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Cancel
            </a>
        </div>

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>
                        <div style="font-weight: 600; margin-bottom: 2px;">Update Failed</div>
                        <ul style="padding-left: 18px; margin: 0; font-size: 13px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('vehicles.update', $vehicle) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Plate Number -->
                <div style="margin-bottom: 20px;">
                    <label class="form-label" for="plate_number">
                        Registration Plate Number <span style="color:#ef4444;">*</span>
                    </label>
                    <input type="text" id="plate_number" name="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}" required class="form-control" style="font-family: 'JetBrains Mono', monospace; font-size: 16px; font-weight: 700; text-transform: uppercase;">
                </div>

                <!-- Owner Name -->
                <div style="margin-bottom: 20px;">
                    <label class="form-label" for="owner_name">
                        Owner / Entity Name <span style="color:#ef4444;">*</span>
                    </label>
                    <input type="text" id="owner_name" name="owner_name" value="{{ old('owner_name', $vehicle->owner_name) }}" required class="form-control">
                </div>

                <!-- Two columns: Vehicle Type & Status -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 20px;">
                    <div>
                        <label class="form-label" for="vehicle_type">Vehicle Classification</label>
                        <select id="vehicle_type" name="vehicle_type" class="form-select">
                            @foreach($vehicleTypes as $type)
                                <option value="{{ $type }}" {{ old('vehicle_type', $vehicle->vehicle_type) === $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label" for="status">Access Status <span style="color:#ef4444;">*</span></label>
                        <select id="status" name="status" class="form-select" required>
                            <option value="active" {{ old('status', $vehicle->status) === 'active' ? 'selected' : '' }}>🟢 Active (Authorized)</option>
                            <option value="inactive" {{ old('status', $vehicle->status) === 'inactive' ? 'selected' : '' }}>🔴 Inactive (Suspended / Denied)</option>
                        </select>
                    </div>
                </div>

                <!-- Notes -->
                <div style="margin-bottom: 26px;">
                    <label class="form-label" for="notes">Administrative Notes</label>
                    <textarea id="notes" name="notes" rows="3" class="form-control">{{ old('notes', $vehicle->notes) }}</textarea>
                </div>

                <!-- Submit Buttons -->
                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
