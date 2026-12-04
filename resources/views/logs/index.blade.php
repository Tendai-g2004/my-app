@extends('layouts.app')

@section('title', 'Access Logs')
@section('page-title', 'Vehicle Access History & Audit Trail')

@section('content')
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <!-- Metric summary chips -->
    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 16px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-clipboard-list" style="color: #2563eb;"></i>
            <span style="font-size: 13px; color: #64748b;">Total Logs:</span>
            <strong style="font-size: 14px; color: #0f172a;">{{ $totalLogs }}</strong>
        </div>
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 16px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-check" style="color: #10b981;"></i>
            <span style="font-size: 13px; color: #64748b;">Granted:</span>
            <strong style="font-size: 14px; color: #10b981;">{{ $totalGranted }}</strong>
        </div>
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 16px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-xmark" style="color: #ef4444;"></i>
            <span style="font-size: 13px; color: #64748b;">Denied:</span>
            <strong style="font-size: 14px; color: #ef4444;">{{ $totalDenied }}</strong>
        </div>
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 16px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-triangle-exclamation" style="color: #f59e0b;"></i>
            <span style="font-size: 13px; color: #64748b;">Review:</span>
            <strong style="font-size: 14px; color: #f59e0b;">{{ $totalReview }}</strong>
        </div>
    </div>

    <!-- Export Action -->
    <a href="{{ route('reports.export-csv', request()->all()) }}" class="btn btn-secondary">
        <i class="fa-solid fa-file-csv"></i>
        <span>Export Filtered CSV</span>
    </a>
</div>

<!-- Search & Filters Bar -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 16px 20px;">
        <form action="{{ route('logs.index') }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
            <!-- Search plate or owner -->
            <div style="flex-grow: 1; min-width: 200px;">
                <label class="form-label" style="font-size: 11px;">Search Plate or Owner</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="e.g. CAS-8821 or Tendai...">
            </div>

            <!-- Result Filter -->
            <div style="min-width: 140px;">
                <label class="form-label" style="font-size: 11px;">Access Result</label>
                <select name="result" class="form-select">
                    <option value="">All Results</option>
                    <option value="GRANTED" {{ request('result') === 'GRANTED' ? 'selected' : '' }}>🟢 GRANTED</option>
                    <option value="DENIED" {{ request('result') === 'DENIED' ? 'selected' : '' }}>🔴 DENIED</option>
                    <option value="REVIEW" {{ request('result') === 'REVIEW' ? 'selected' : '' }}>🟡 REVIEW</option>
                </select>
            </div>

            <!-- Gate Filter -->
            <div style="min-width: 150px;">
                <label class="form-label" style="font-size: 11px;">Gate Point</label>
                <select name="gate_id" class="form-select">
                    <option value="">All Gates</option>
                    @foreach($gates as $gate)
                        <option value="{{ $gate->id }}" {{ request('gate_id') == $gate->id ? 'selected' : '' }}>{{ $gate->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Start Date -->
            <div style="min-width: 130px;">
                <label class="form-label" style="font-size: 11px;">From Date</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
            </div>

            <!-- End Date -->
            <div style="min-width: 130px;">
                <label class="form-label" style="font-size: 11px;">To Date</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
            </div>

            <!-- Submit -->
            <div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-filter"></i> Apply
                </button>
            </div>

            @if(request()->hasAny(['search', 'result', 'gate_id', 'start_date', 'end_date']))
                <div>
                    <a href="{{ route('logs.index') }}" class="btn btn-secondary" title="Clear Filters">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

<!-- Access Logs Table Card -->
<div class="card">
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="sg-table">
                <thead>
                    <tr>
                        <th>Log #</th>
                        <th>Plate Number</th>
                        <th>Matched Vehicle & Owner</th>
                        <th>Verification Gate</th>
                        <th>Result</th>
                        <th>Confidence</th>
                        <th>Timestamp</th>
                        <th>Reason / Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td style="font-family: monospace; font-size: 12px; color: #94a3b8;">
                                #{{ $log->id }}
                            </td>
                            <td>
                                <span class="plate-badge">{{ $log->plate_number }}</span>
                            </td>
                            <td>
                                @if($log->vehicle)
                                    <div style="font-weight: 600; color: #0f172a;">{{ $log->vehicle->owner_name }}</div>
                                    <div style="font-size: 11px; color: #64748b;">
                                        {{ $log->vehicle->vehicle_type ?: 'Vehicle' }} • 
                                        <span style="color: {{ $log->vehicle->isActive() ? '#10b981' : '#ef4444' }};">
                                            {{ strtoupper($log->vehicle->status) }}
                                        </span>
                                    </div>
                                @else
                                    <span style="color: #94a3b8; font-style: italic; font-size: 13px;">Unregistered Visitor</span>
                                @endif
                            </td>
                            <td>
                                <div style="font-size: 13px; font-weight: 500;">{{ $log->gate?->name ?? 'Main Gate' }}</div>
                                <div style="font-size: 11px; color: #64748b;">{{ $log->gate?->location ?? 'Main Entrance' }}</div>
                            </td>
                            <td>
                                @if($log->isGranted())
                                    <span class="badge badge-granted">
                                        <i class="fa-solid fa-circle-check"></i> GRANTED
                                    </span>
                                @elseif($log->isDenied())
                                    <span class="badge badge-denied">
                                        <i class="fa-solid fa-circle-xmark"></i> DENIED
                                    </span>
                                @else
                                    <span class="badge badge-review">
                                        <i class="fa-solid fa-triangle-exclamation"></i> REVIEW
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <span style="font-weight: 700; font-size: 13px; color: {{ $log->confidence >= 60 ? '#10b981' : '#f59e0b' }};">
                                        {{ number_format($log->confidence, 1) }}%
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 13px; font-weight: 500; color: #0f172a;">{{ $log->created_at->format('M d, Y') }}</div>
                                <div style="font-size: 11px; color: #64748b;">{{ $log->created_at->format('H:i:s') }} ({{ $log->created_at->diffForHumans() }})</div>
                            </td>
                            <td style="max-width: 240px;">
                                <div style="font-size: 12px; color: #334155; line-height: 1.3;">
                                    {{ $log->decision_reason ?: 'Automated decision.' }}
                                </div>
                                @if($log->operator_notes)
                                    <div style="font-size: 11px; color: #2563eb; margin-top: 2px;">
                                        <i class="fa-solid fa-comment-dots"></i> {{ $log->operator_notes }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: #94a3b8; padding: 40px 20px;">
                                <i class="fa-solid fa-clipboard-list" style="font-size: 32px; color: #cbd5e1; margin-bottom: 12px;"></i>
                                <p style="font-size: 15px; font-weight: 500; color: #64748b;">No access logs found matching current filters.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div style="padding: 16px 20px; border-top: 1px solid #e2e8f0;">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
