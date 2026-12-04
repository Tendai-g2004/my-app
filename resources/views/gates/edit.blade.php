@extends('layouts.app')

@section('title', 'Configure Gate ' . $gate->name)
@section('page-title', 'Configure Gate')

@section('content')
<div style="max-width: 680px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-gear" style="color: #2563eb;"></i>
                <span>Configure Gate [{{ $gate->name }}]</span>
            </div>
            <a href="{{ route('gates.index') }}" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Cancel
            </a>
        </div>

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>
                        <div style="font-weight: 600;">Validation Errors</div>
                        <ul style="padding-left: 18px; margin: 0; font-size: 13px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('gates.update', $gate) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 20px;">
                    <label class="form-label" for="name">Gate Identifier / Name <span style="color:#ef4444;">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $gate->name) }}" required class="form-control">
                </div>

                <div style="margin-bottom: 20px;">
                    <label class="form-label" for="location">Physical Location <span style="color:#ef4444;">*</span></label>
                    <input type="text" id="location" name="location" value="{{ old('location', $gate->location) }}" required class="form-control">
                </div>

                <div style="margin-bottom: 20px;">
                    <label class="form-label" for="status">Operational Status <span style="color:#ef4444;">*</span></label>
                    <select id="status" name="status" class="form-select" required>
                        <option value="online" {{ old('status', $gate->status) === 'online' ? 'selected' : '' }}>🟢 Online (Operational)</option>
                        <option value="offline" {{ old('status', $gate->status) === 'offline' ? 'selected' : '' }}>🔴 Offline (Maintenance / Disabled)</option>
                    </select>
                </div>

                <!-- Hardware controller section -->
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 18px; margin-bottom: 24px;">
                    <div style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 4px;">
                        <i class="fa-solid fa-microchip" style="color: #2563eb;"></i> Physical Hardware Controller Integration
                    </div>
                    <p style="font-size: 12px; color: #64748b; margin-bottom: 14px;">
                        Set IP address and port to interface with an electronic barrier motor or relay.
                    </p>

                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label class="form-label" for="hardware_ip">Controller IP Address</label>
                            <input type="text" id="hardware_ip" name="hardware_ip" value="{{ old('hardware_ip', $gate->hardware_ip) }}" placeholder="e.g. 192.168.1.150" class="form-control">
                        </div>
                        <div>
                            <label class="form-label" for="hardware_port">Port</label>
                            <input type="number" id="hardware_port" name="hardware_port" value="{{ old('hardware_port', $gate->hardware_port ?: 80) }}" class="form-control">
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="hardware_token">Controller Auth Token / API Secret (Optional)</label>
                        <input type="password" id="hardware_token" name="hardware_token" value="{{ old('hardware_token', $gate->hardware_token) }}" placeholder="Leave blank if unchanged" class="form-control">
                    </div>
                </div>

                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <a href="{{ route('gates.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Save Configuration
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
