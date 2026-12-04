@extends('layouts.app')

@section('title', 'Gate Management')
@section('page-title', 'Physical Gates & Barrier Controls')

@section('content')
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <!-- Metric summary chips -->
    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 16px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-torii-gate" style="color: #2563eb;"></i>
            <span style="font-size: 13px; color: #64748b;">Total Gates:</span>
            <strong style="font-size: 14px; color: #0f172a;">{{ $gates->count() }}</strong>
        </div>
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 16px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle" style="color: #10b981; font-size: 10px;"></i>
            <span style="font-size: 13px; color: #64748b;">Online:</span>
            <strong style="font-size: 14px; color: #10b981;">{{ $onlineCount }}</strong>
        </div>
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 16px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle" style="color: #ef4444; font-size: 10px;"></i>
            <span style="font-size: 13px; color: #64748b;">Offline:</span>
            <strong style="font-size: 14px; color: #ef4444;">{{ $offlineCount }}</strong>
        </div>
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 16px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-lock-open" style="color: #f59e0b;"></i>
            <span style="font-size: 13px; color: #64748b;">Barriers Open:</span>
            <strong style="font-size: 14px; color: #f59e0b;">{{ $openCount }}</strong>
        </div>
    </div>

    <!-- Action Button -->
    <a href="{{ route('gates.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i>
        <span>Add New Gate</span>
    </a>
</div>

<!-- Hardware Status Notification Banner -->
<div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 14px 18px; margin-bottom: 24px; display: flex; align-items: flex-start; gap: 12px;">
    <i class="fa-solid fa-circle-info" style="color: #2563eb; font-size: 18px; margin-top: 2px;"></i>
    <div style="font-size: 13px; color: #1e40af; line-height: 1.5;">
        <strong>Hardware Controller Architecture:</strong> Physical relays or barrier controllers can be linked by specifying an IP address and port in the gate settings. If no physical hardware controller is attached or responding, the system operates in verified software-managed mode and will <em>never</em> falsely report a physical hardware pulse as successful.
    </div>
</div>

<!-- Gates Grid Layout -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
    @forelse($gates as $gate)
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header" style="background: {{ $gate->isOnline() ? '#ffffff' : '#f8fafc' }};">
                <div class="card-title">
                    <i class="fa-solid fa-torii-gate" style="color: {{ $gate->isOnline() ? '#2563eb' : '#94a3b8' }};"></i>
                    <span>{{ $gate->name }}</span>
                </div>
                <div>
                    @if($gate->isOnline())
                        <span class="badge badge-online">
                            <i class="fa-solid fa-circle" style="font-size: 6px;"></i> ONLINE
                        </span>
                    @else
                        <span class="badge badge-offline">
                            <i class="fa-solid fa-circle" style="font-size: 6px;"></i> OFFLINE
                        </span>
                    @endif
                </div>
            </div>

            <div class="card-body">
                <div style="margin-bottom: 16px;">
                    <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">Location</div>
                    <div style="font-size: 14px; font-weight: 600; color: #0f172a;">
                        <i class="fa-solid fa-location-dot" style="color: #ef4444; margin-right: 4px;"></i>
                        {{ $gate->location }}
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px; background: #f8fafc; padding: 12px; border-radius: 8px;">
                    <div>
                        <div style="font-size: 11px; color: #64748b;">Barrier Status</div>
                        <div style="margin-top: 4px;">
                            @if($gate->isOpen())
                                <span class="badge badge-warning">
                                    <i class="fa-solid fa-lock-open"></i> OPENED
                                </span>
                            @else
                                <span class="badge badge-info">
                                    <i class="fa-solid fa-lock"></i> CLOSED
                                </span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 11px; color: #64748b;">Total Logs</div>
                        <div style="font-size: 16px; font-weight: 700; color: #0f172a; margin-top: 2px;">
                            {{ $gate->access_logs_count }} entries
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 20px; font-size: 12px; color: #64748b; line-height: 1.4;">
                    <strong>Hardware Endpoint:</strong>
                    @if($gate->hasHardwareConfigured())
                        <span style="font-family: monospace; background: #f1f5f9; padding: 2px 6px; border-radius: 4px;">
                            {{ $gate->hardware_ip }}:{{ $gate->hardware_port ?: 80 }}
                        </span>
                        @if($gate->is_hardware_connected)
                            <span style="color: #10b981; font-weight: 600;">(Connected)</span>
                        @else
                            <span style="color: #f59e0b; font-weight: 600;">(Standby)</span>
                        @endif
                    @else
                        <span style="color: #94a3b8; font-style: italic;">None (Virtual Controller)</span>
                    @endif
                    @if($gate->last_action)
                        <div style="margin-top: 6px; font-size: 11px; color: #94a3b8;">
                            Last Action: {{ $gate->last_action }} ({{ $gate->last_action_at?->diffForHumans() }})
                        </div>
                    @endif
                </div>

                <!-- Barrier Control Buttons -->
                <div style="display: flex; gap: 10px; margin-bottom: 16px;">
                    @if($gate->isOpen())
                        <form action="{{ route('gates.close', $gate) }}" method="POST" style="flex: 1;">
                            @csrf
                            <button type="submit" class="btn btn-secondary" style="width: 100%;">
                                <i class="fa-solid fa-lock"></i> Close Barrier
                            </button>
                        </form>
                    @else
                        <form action="{{ route('gates.open', $gate) }}" method="POST" style="flex: 1;">
                            @csrf
                            <button type="submit" class="btn btn-primary" style="width: 100%;" {{ !$gate->isOnline() ? 'disabled' : '' }}>
                                <i class="fa-solid fa-lock-open"></i> Open Barrier
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('gates.toggle-status', $gate) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary" title="Toggle Online/Offline State">
                            <i class="fa-solid fa-power-off" style="color: {{ $gate->isOnline() ? '#10b981' : '#ef4444' }};"></i>
                        </button>
                    </form>
                </div>

                <!-- Footer Edit / Delete actions -->
                <div style="border-top: 1px solid #f1f5f9; padding-top: 12px; display: flex; justify-content: space-between; align-items: center;">
                    <a href="{{ route('gates.edit', $gate) }}" style="font-size: 13px; color: #2563eb; text-decoration: none; font-weight: 600;">
                        <i class="fa-solid fa-gear"></i> Configure
                    </a>

                    <form action="{{ route('gates.destroy', $gate) }}" method="POST" onsubmit="return confirm('Remove gate [{{ $gate->name }}] from system?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: none; border: none; font-size: 12px; color: #ef4444; cursor: pointer;">
                            <i class="fa-solid fa-trash-can"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 40px;">
            <i class="fa-solid fa-torii-gate" style="font-size: 32px; color: #94a3b8; margin-bottom: 12px;"></i>
            <h3>No Gates Configured</h3>
            <p style="color: #64748b; font-size: 14px; margin-top: 4px;">Click the button below to register your first perimeter gate.</p>
            <a href="{{ route('gates.create') }}" class="btn btn-primary" style="margin-top: 16px;">Add Gate</a>
        </div>
    @endforelse
</div>
@endsection
