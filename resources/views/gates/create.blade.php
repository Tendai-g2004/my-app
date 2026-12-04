@extends('layouts.app')

@section('title', 'Add Gate')
@section('page-title', 'Configure New Gate')

@section('content')
<div style="max-width: 680px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-torii-gate" style="color: #2563eb;"></i>
                <span>Gate Configuration</span>
            </div>
            <a href="{{ route('gates.index') }}" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Back to Gates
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

            <form action="{{ route('gates.store') }}" method="POST">
                @csrf

                <div style="margin-bottom: 20px;">
                    <label class="form-label" for="name">Gate Identifier / Name <span style="color:#ef4444;">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Gate 1 - Main North Entrance" class="form-control">
                </div>

                <div style="margin-bottom: 20px;">
                    <label class="form-label" for="location">Physical Location <span style="color:#ef4444;">*</span></label>
                    <input type="text" id="location" name="location" value="{{ old('location') }}" required placeholder="e.g. North Perimeter, Main Campus Gatehouse" class="form-control">
                </div>

                <div style="margin-bottom: 20px;">
                    <label class="form-label" for="status">Initial Status <span style="color:#ef4444;">*</span></label>
                    <select id="status" name="status" class="form-select" required>
                        <option value="online" {{ old('status', 'online') === 'online' ? 'selected' : '' }}>🟢 Online (Operational)</option>
                        <option value="offline" {{ old('status') === 'offline' ? 'selected' : '' }}>🔴 Offline (Maintenance / Disabled)</option>
                    </select>
                </div>

                <!-- Hardware controller section -->
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 18px; margin-bottom: 24px;">
                    <div style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 4px;">
                        <i class="fa-solid fa-microchip" style="color: #2563eb;"></i> Physical Hardware Controller Integration (Optional)
                    </div>
                    <p style="font-size: 12px; color: #64748b; margin-bottom: 14px;">
                        Provide the IP address and port of your physical barrier relay (e.g. ESP32, Raspberry Pi relay, Shelly IP relay, or Modbus TCP barrier).
                    </p>

                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label class="form-label" for="hardware_ip">Controller IP Address</label>
                            <input type="text" id="hardware_ip" name="hardware_ip" value="{{ old('hardware_ip') }}" placeholder="e.g. 192.168.1.150" class="form-control">
                        </div>
                        <div>
                            <label class="form-label" for="hardware_port">Port</label>
                            <input type="number" id="hardware_port" name="hardware_port" value="{{ old('hardware_port', 80) }}" class="form-control">
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="hardware_token">Controller Auth Token / API Secret (Optional)</label>
                        <input type="password" id="hardware_token" name="hardware_token" value="{{ old('hardware_token') }}" placeholder="Optional controller password" class="form-control">
                    </div>
                </div>

                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <a href="{{ route('gates.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-check"></i> Create Gate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
