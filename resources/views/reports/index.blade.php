@extends('layouts.app')

@section('title', 'Reports & Analytics')
@section('page-title', 'Security Access Control Reports')

@section('content')
<!-- Filter & Export Controls Bar -->
<div class="card" style="margin-bottom: 24px;">
    <div class="card-body" style="padding: 16px 20px;">
        <form action="{{ route('reports.index') }}" method="GET" style="display: flex; gap: 14px; flex-wrap: wrap; align-items: flex-end; justify-content: space-between;">
            <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
                <div>
                    <label class="form-label" style="font-size: 11px;">Reporting Start Date</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="form-control" style="width: 160px;">
                </div>
                <div>
                    <label class="form-label" style="font-size: 11px;">Reporting End Date</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="form-control" style="width: 160px;">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-arrows-rotate"></i> Update Report
                    </button>
                </div>
            </div>

            <!-- Export Buttons -->
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('reports.export-csv', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-secondary">
                    <i class="fa-solid fa-file-csv" style="color: #10b981;"></i>
                    <span>Export CSV</span>
                </a>
                <a href="{{ route('reports.print', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="btn btn-secondary">
                    <i class="fa-solid fa-file-pdf" style="color: #ef4444;"></i>
                    <span>Print / PDF</span>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Executive Summary Counters -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; margin-bottom: 24px;">
    <div class="card" style="margin-bottom: 0; padding: 20px;">
        <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase;">Total Access Scans</div>
        <div style="font-size: 28px; font-weight: 800; color: #0f172a; margin-top: 6px;">{{ number_format($totalScans) }}</div>
        <div style="font-size: 12px; color: #94a3b8; margin-top: 4px;">In selected period</div>
    </div>

    <div class="card" style="margin-bottom: 0; padding: 20px; border-left: 4px solid #10b981;">
        <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase;">Granted Entries</div>
        <div style="font-size: 28px; font-weight: 800; color: #10b981; margin-top: 6px;">{{ number_format($grantedScans) }}</div>
        <div style="font-size: 12px; color: #10b981; margin-top: 4px;">{{ $grantRate }}% approval rate</div>
    </div>

    <div class="card" style="margin-bottom: 0; padding: 20px; border-left: 4px solid #ef4444;">
        <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase;">Denied Entries</div>
        <div style="font-size: 28px; font-weight: 800; color: #ef4444; margin-top: 6px;">{{ number_format($deniedScans) }}</div>
        <div style="font-size: 12px; color: #ef4444; margin-top: 4px;">
            {{ $totalScans > 0 ? round(($deniedScans / $totalScans) * 100, 1) : 0 }}% rejected
        </div>
    </div>

    <div class="card" style="margin-bottom: 0; padding: 20px; border-left: 4px solid #f59e0b;">
        <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase;">Flagged for Review</div>
        <div style="font-size: 28px; font-weight: 800; color: #f59e0b; margin-top: 6px;">{{ number_format($reviewScans) }}</div>
        <div style="font-size: 12px; color: #f59e0b; margin-top: 4px;">Uncertain recognitions</div>
    </div>
</div>

<!-- Charts Section -->
<div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px; margin-bottom: 24px;">
    <!-- 7-Day / Weekly Access Volume -->
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-chart-column" style="color: #2563eb;"></i>
                <span>Weekly Access Breakdown (Last 7 Days)</span>
            </div>
        </div>
        <div class="card-body">
            <div style="height: 260px;">
                <canvas id="weeklyBarChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Monthly Trend Chart -->
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-chart-line" style="color: #2563eb;"></i>
                <span>Monthly Traffic Trend (Past 6 Months)</span>
            </div>
        </div>
        <div class="card-body">
            <div style="height: 260px;">
                <canvas id="monthlyTrendChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Grid: Top Detected Vehicles & Gate Activity -->
<div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px;">
    <!-- Most Frequently Detected Vehicles -->
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-ranking-star" style="color: #2563eb;"></i>
                <span>Most Frequently Detected Vehicles</span>
            </div>
            <span style="font-size: 12px; color: #64748b;">Top 8 in Period</span>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="sg-table">
                    <thead>
                        <tr>
                            <th>Plate Number</th>
                            <th>Owner / Details</th>
                            <th>Status</th>
                            <th>Scan Count</th>
                            <th>Last Seen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topVehicles as $v)
                            <tr>
                                <td>
                                    <span class="plate-badge">{{ $v->plate_number }}</span>
                                </td>
                                <td>
                                    <div style="font-weight: 600; font-size: 13px;">{{ $v->owner_name }}</div>
                                    <div style="font-size: 11px; color: #64748b;">{{ $v->vehicle_type }}</div>
                                </td>
                                <td>
                                    @if($v->status === 'active')
                                        <span class="badge badge-active" style="font-size: 10px;">ACTIVE</span>
                                    @elseif($v->status === 'inactive')
                                        <span class="badge badge-inactive" style="font-size: 10px;">INACTIVE</span>
                                    @else
                                        <span class="badge badge-warning" style="font-size: 10px;">GUEST</span>
                                    @endif
                                </td>
                                <td>
                                    <strong style="color: #2563eb; font-size: 14px;">{{ $v->scan_count }}</strong>
                                </td>
                                <td style="font-size: 12px; color: #64748b;">
                                    {{ \Carbon\Carbon::parse($v->last_seen)->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: #94a3b8; padding: 24px;">
                                    No vehicle detections recorded in this time range.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Gate Activity Summary -->
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-torii-gate" style="color: #2563eb;"></i>
                <span>Gate Traffic Distribution</span>
            </div>
        </div>
        <div class="card-body">
            @forelse($gateActivity as $g)
                @php
                    $pct = $totalScans > 0 ? round(($g->access_logs_count / $totalScans) * 100, 1) : 0;
                @endphp
                <div style="margin-bottom: 18px;">
                    <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; color: #0f172a; margin-bottom: 4px;">
                        <span>{{ $g->name }}</span>
                        <span>{{ $g->access_logs_count }} ({{ $pct }}%)</span>
                    </div>
                    <div style="font-size: 11px; color: #64748b; margin-bottom: 6px;">{{ $g->location }}</div>
                    <div style="height: 8px; background: #e2e8f0; border-radius: 999px; overflow: hidden;">
                        <div style="width: {{ $pct }}%; height: 100%; background: #2563eb; border-radius: 999px;"></div>
                    </div>
                </div>
            @empty
                <p style="text-align: center; color: #94a3b8; font-size: 13px;">No gates configured.</p>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Weekly Bar Chart
        const weeklyCtx = document.getElementById('weeklyBarChart')?.getContext('2d');
        if (weeklyCtx) {
            new Chart(weeklyCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($weeklyStats['labels']) !!},
                    datasets: [
                        {
                            label: 'Granted',
                            data: {!! json_encode($weeklyStats['granted']) !!},
                            backgroundColor: '#10b981',
                            borderRadius: 4,
                        },
                        {
                            label: 'Denied',
                            data: {!! json_encode($weeklyStats['denied']) !!},
                            backgroundColor: '#ef4444',
                            borderRadius: 4,
                        },
                        {
                            label: 'Review',
                            data: {!! json_encode($weeklyStats['review']) !!},
                            backgroundColor: '#f59e0b',
                            borderRadius: 4,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', labels: { boxWidth: 12, font: { family: 'Inter', size: 12 } } }
                    },
                    scales: {
                        x: { stacked: true, grid: { display: false } },
                        y: { stacked: true, beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1 } }
                    }
                }
            });
        }

        // Monthly Trend Line Chart
        const monthlyCtx = document.getElementById('monthlyTrendChart')?.getContext('2d');
        if (monthlyCtx) {
            new Chart(monthlyCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($monthlyStats['labels']) !!},
                    datasets: [{
                        label: 'Access Volume',
                        data: {!! json_encode($monthlyStats['counts']) !!},
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        fill: true,
                        tension: 0.3,
                        borderWidth: 2,
                        pointRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1 } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection
