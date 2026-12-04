@extends('layouts.app')

@section('title', 'Register Vehicle')
@section('page-title', 'Register New Vehicle')

@section('content')
<div style="max-width: 680px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-car-tunnel" style="color: #2563eb;"></i>
                <span>Vehicle Authorization Form</span>
            </div>
            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Back to Directory
            </a>
        </div>

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>
                        <div style="font-weight: 600; margin-bottom: 2px;">Registration Failed</div>
                        <ul style="padding-left: 18px; margin: 0; font-size: 13px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('vehicles.store') }}" method="POST">
                @csrf

                <!-- Plate Number -->
                <div style="margin-bottom: 20px;">
                    <label class="form-label" for="plate_number">
                        Registration Plate Number <span style="color:#ef4444;">*</span>
                    </label>
                    <input type="text" id="plate_number" name="plate_number" value="{{ old('plate_number') }}" required placeholder="e.g. CAS-8821 or ABC 1234" class="form-control" style="font-family: 'JetBrains Mono', monospace; font-size: 16px; font-weight: 700; text-transform: uppercase;">
                    <div style="font-size: 12px; color: #94a3b8; margin-top: 4px;">Must be unique. Spaces and hyphens are supported and normalized.</div>
                </div>

                <!-- Owner Name -->
                <div style="margin-bottom: 20px;">
                    <label class="form-label" for="owner_name">
                        Owner / Entity Name <span style="color:#ef4444;">*</span>
                    </label>
                    <input type="text" id="owner_name" name="owner_name" value="{{ old('owner_name') }}" required placeholder="e.g. Tendai Guduri or Apex Logistics Ltd" class="form-control">
                </div>

                <!-- Two columns: Vehicle Type & Status -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 20px;">
                    <div>
                        <label class="form-label" for="vehicle_type">Vehicle Classification</label>
                        <select id="vehicle_type" name="vehicle_type" class="form-select">
                            @foreach($vehicleTypes as $type)
                                <option value="{{ $type }}" {{ old('vehicle_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label" for="status">Access Status <span style="color:#ef4444;">*</span></label>
                        <select id="status" name="status" class="form-select" required>
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>🟢 Active (Authorized)</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>🔴 Inactive (Suspended / Denied)</option>
                        </select>
                    </div>
                </div>

                <!-- Notes / Department / Phone -->
                <div style="margin-bottom: 26px;">
                    <label class="form-label" for="notes">Administrative Notes (Optional)</label>
                    <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="e.g. Executive staff, parking bay #14, contact details...">{{ old('notes') }}</textarea>
                </div>

                <!-- Submit Buttons -->
                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-check"></i> Register Vehicle
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
