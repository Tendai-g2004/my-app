@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Security Monitoring')

@push('styles')
<style>
    /* --------------------------------------------------
       SMARTGATE — MIST SAGE + GMB CORPORATE ACCENTS
    -------------------------------------------------- */

    :root {
        --main-bg: #eef1f0;
        --card-bg: #fafbfa;
        --border-color: #dde3e1;
        --text-primary: #26302f;
        --text-secondary: #6f7c7a;
        --text-muted: #899491;
        --blue-accent: #4f6f6a;
        --blue-hover: #405d58;
        --green-status: #1f5e3b;
        --red-status: #9a5252;
        --orange-status: #c9971a;

        /* GMB corporate accent palette */
        --gmb-green: #1f5e3b;
        --gmb-green-dark: #16452b;
        --gmb-green-soft: #e4efe8;
        --gmb-gold: #c9971a;
        --gmb-gold-dark: #8f6910;
        --gmb-gold-soft: #f6eed7;
    }

    body {
        background: var(--main-bg);
        color: var(--text-primary);
    }

    .content-body {
        padding: 24px 30px 36px;
    }

    /* Main Dashboard Layout */

    .dashboard {
        max-width: 1600px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .dashboard-top-grid {
        display: grid;
        grid-template-columns: 1fr 1.15fr;
        gap: 18px;
        align-items: stretch;
    }

    /* Shared dashboard panels */

    .dashboard-panel {
        background: #fafbfa;
        border: 1px solid #dde3e1;
        border-top: 2px solid var(--gmb-green);
        border-radius: 9px;
        overflow: hidden;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }

    .panel-header {
        padding: 14px 20px;
        border-bottom: 1px solid #e5e9e7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        background: #fafbfa;
    }

    .panel-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #26302f;
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .panel-title i {
        color: var(--gmb-green);
        font-size: 14px;
    }

    .panel-header-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .panel-link {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--gmb-green);
        text-decoration: none;
        white-space: nowrap;
        border-bottom: 1px solid transparent;
        transition: color 0.15s ease, border-color 0.15s ease;
    }

    .panel-link:hover {
        color: var(--gmb-green-dark);
        border-bottom-color: var(--gmb-gold);
    }

    .panel-body {
        padding: 18px 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    /* 1. Live Camera Recording (Left) */

    .camera-gate-select {
        padding: 5px 9px;
        border: 1px solid #cfd8d4;
        border-radius: 6px;
        background: #ffffff;
        color: #26302f;
        font-size: 11px;
        font-weight: 600;
        outline: none;
        max-width: 195px;
    }

    .camera-gate-select:focus {
        border-color: var(--gmb-green);
    }

    .camera-screen {
        flex: 1;
        min-height: 270px;
        position: relative;
        overflow: hidden;
        /* Entrance background photo: public/images/entrance-camera.jpg */
        background-color: #14241b;
        background-image:
            linear-gradient(rgba(14, 26, 19, 0.45), rgba(12, 22, 17, 0.72)),
            url('{{ asset('images/entrance-camera.jpg') }}');
        background-size: cover, cover;
        background-position: center, center;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #d6e2dd;
    }

    .camera-screen::before,
    .camera-screen::after {
        content: "";
        position: absolute;
        width: 48px;
        height: 48px;
        border-color: rgba(201, 151, 26, 0.55);
        border-style: solid;
        z-index: 2;
        pointer-events: none;
    }

    .camera-screen::before {
        top: 14px;
        left: 14px;
        border-width: 1.5px 0 0 1.5px;
    }

    .camera-screen::after {
        right: 14px;
        bottom: 54px;
        border-width: 0 1.5px 1.5px 0;
    }

    .camera-video {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: none;
        z-index: 1;
    }

    .camera-placeholder {
        text-align: center;
        z-index: 2;
        padding: 24px 22px 58px;
        max-width: 360px;
    }

    .camera-placeholder i {
        font-size: 30px;
        color: var(--gmb-gold);
        margin-bottom: 10px;
    }

    .camera-placeholder h3 {
        font-size: 14.5px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #edf3ef;
    }

    .camera-placeholder p {
        color: #b7c6be;
        font-size: 11.5px;
        line-height: 1.5;
    }

    .camera-top-label {
        position: absolute;
        top: 12px;
        left: 16px;
        right: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 3;
        font-size: 10px;
        letter-spacing: 0.04em;
        color: #d6e2dd;
        pointer-events: none;
    }

    .camera-top-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 9px;
        border-radius: 5px;
        background: rgba(15, 25, 20, 0.72);
        border: 1px solid rgba(255, 255, 255, 0.14);
        font-weight: 600;
    }

    .camera-live-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #899491;
    }

    .camera-live-dot.active {
        background: #4ade80;
    }

    .camera-live-dot.error {
        background: #ef4444;
    }

    .camera-processing-badge {
        display: none;
        align-items: center;
        gap: 6px;
        padding: 4px 9px;
        border-radius: 5px;
        background: rgba(31, 94, 59, 0.88);
        border: 1px solid rgba(201, 151, 26, 0.65);
        color: #ffffff;
        font-weight: 700;
    }

    .camera-processing-badge.visible {
        display: inline-flex;
    }

    .camera-controls-bar {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 3;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 9px 14px;
        background: rgba(16, 28, 21, 0.86);
        border-top: 1px solid rgba(255, 255, 255, 0.10);
        flex-wrap: wrap;
    }

    .camera-btn-group {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .cam-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 5px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        background: rgba(255, 255, 255, 0.08);
        color: #edf3ef;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .cam-btn:hover:not(:disabled) {
        background: rgba(255, 255, 255, 0.16);
    }

    .cam-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .cam-btn.primary {
        background: var(--gmb-green);
        border-color: rgba(201, 151, 26, 0.55);
        color: #ffffff;
    }

    .cam-btn.primary:hover:not(:disabled) {
        background: var(--gmb-green-dark);
    }

    .cam-btn.stop {
        background: #9a5252;
        border-color: rgba(255, 255, 255, 0.2);
        color: #ffffff;
    }

    .cam-btn.demo {
        border-color: rgba(201, 151, 26, 0.55);
        color: #f6eed7;
    }

    .camera-interval-note {
        font-size: 10.5px;
        color: #b7c6be;
        white-space: nowrap;
    }

    /* Image upload / drag-and-drop inside the camera panel */

    .camera-screen {
        cursor: pointer;
    }

    .camera-controls-bar {
        cursor: default;
    }

    .camera-screen.drag-over {
        outline: 2px dashed var(--gmb-gold);
        outline-offset: -10px;
        background-color: rgba(201, 151, 26, 0.08);
    }

    .camera-preview {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 46px;
        width: 100%;
        height: calc(100% - 46px);
        object-fit: contain;
        background: #0f1a14;
        display: none;
        z-index: 1;
    }

    /* Scanning effect over the camera panel */

    .scan-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 46px;
        z-index: 2;
        display: none;
        overflow: hidden;
        pointer-events: none;
        background: rgba(242, 201, 76, 0.05);
    }

    .camera-screen.scanning .scan-overlay {
        display: block;
    }

    .camera-screen.scanning {
        box-shadow: inset 0 0 0 2px rgba(242, 201, 76, 0.55);
    }

    .scan-line {
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        height: 3px;
        background: linear-gradient(90deg, transparent, #f2c94c 20%, #fff3c4 50%, #f2c94c 80%, transparent);
        box-shadow: 0 0 18px 6px rgba(242, 201, 76, 0.55);
        animation: scanSweep 1.7s ease-in-out infinite alternate;
    }

    .scan-line::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 3px;
        height: 90px;
        background: linear-gradient(to top, rgba(242, 201, 76, 0.28), transparent);
    }

    @keyframes scanSweep {
        from { top: 0; }
        to   { top: calc(100% - 3px); }
    }

    /* Inline Recognition Result Strip (inside Live Camera Recording panel) */

    .camera-result-bar {
        padding: 13px 16px;
        border-top: 1px solid #e2e8e4;
        background: #f5f7f6;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .result-top-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .result-plate-group {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
    }

    .result-confidence {
        font-size: 11.5px;
        font-weight: 600;
        color: #5c6a67;
    }

    .result-source-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .result-source-tag.real {
        background: #e4efe8;
        color: #1f5e3b;
        border: 1px solid #c3dccb;
    }

    .result-source-tag.demo {
        background: #f6eed7;
        color: #8f6910;
        border: 1px solid #e6d095;
    }

    .result-source-tag.err {
        background: #f4e3e1;
        color: #9a5252;
        border: 1px solid #e6c6c3;
    }

    .result-detail-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        font-size: 11.5px;
        color: #48534f;
        flex-wrap: wrap;
    }

    .result-hardware-note {
        font-size: 10.5px;
        color: #6f7c7a;
    }

    .result-retry-btn {
        padding: 4px 10px;
        border-radius: 5px;
        border: 1px solid #cbd6d0;
        background: #ffffff;
        color: #26302f;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
    }

    .result-retry-btn:hover {
        background: #eef2f0;
    }

    /* 2. Activity Analytics (Right) */

    .chart-container {
        position: relative;
        flex: 1;
        min-height: 295px;
        width: 100%;
    }

    /* 3. Recent Vehicle Entries (Bottom) */

    .dashboard-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .dashboard-table th {
        background: #f2f5f3;
        color: #5c6a67;
        padding: 11px 18px;
        font-size: 10.5px;
        font-weight: 700;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1.5px solid rgba(31, 94, 59, 0.22);
        white-space: nowrap;
    }

    .dashboard-table td {
        padding: 13px 18px;
        font-size: 12px;
        color: #3c4844;
        border-bottom: 1px solid #edf0ee;
        vertical-align: middle;
    }

    .dashboard-table tr:last-child td {
        border-bottom: none;
    }

    .dashboard-table tr:hover td {
        background: #f4f7f5;
    }

    .plate-badge {
        display: inline-flex;
        align-items: center;
        font-family: 'JetBrains Mono', monospace;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.6px;
        padding: 4px 8px;
        border: 1px solid #cbd6d0;
        border-left: 3px solid var(--gmb-gold);
        border-radius: 5px;
        background: #f3f6f4;
        color: #26302f;
        box-shadow: none;
        white-space: nowrap;
    }

    .log-owner {
        font-weight: 600;
        color: #26302f;
    }

    .log-subtext {
        display: block;
        font-size: 10.5px;
        color: #899491;
        margin-top: 2px;
    }

    .log-time {
        white-space: nowrap;
        color: #5c6a67;
        font-size: 11.5px;
    }

    /* Status pills */

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 20px;
        padding: 4px 9px;
        font-size: 10.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-pill i {
        font-size: 7px;
    }

    .status-pill.online,
    .status-pill.granted {
        background: var(--gmb-green-soft);
        color: var(--gmb-green);
    }

    .status-pill.offline,
    .status-pill.denied {
        background: #f4e3e1;
        color: #9a5252;
    }

    .status-pill.review {
        background: var(--gmb-gold-soft);
        color: var(--gmb-gold-dark);
    }

    .empty-state {
        text-align: center;
        color: #899491;
        font-size: 12px;
        padding: 32px 12px;
    }

    .empty-state i {
        display: block;
        font-size: 22px;
        margin-bottom: 9px;
        color: #aab5b0;
    }

    /* Responsive */

    @media (max-width: 980px) {
        .dashboard-top-grid {
            grid-template-columns: 1fr;
        }

        .content-body {
            padding: 20px;
        }
    }

    @media (max-width: 640px) {
        .content-body {
            padding: 15px;
        }

        .panel-header {
            padding: 13px 15px;
            flex-wrap: wrap;
        }

        .panel-body {
            padding: 14px 15px;
        }
    }
</style>
@endpush

@section('content')
<div class="dashboard">

    {{-- Top Row: Live Camera Recording (Left) + Activity Analytics (Right) --}}
    <section class="dashboard-top-grid">

        {{-- 1. Live Camera Recording (Left) --}}
        <div class="dashboard-panel" id="liveCameraPanel">
            <div class="panel-header">
                <div class="panel-title">
                    <i class="fa-solid fa-video"></i>
                    Live Camera Recording
                </div>

                <div class="panel-header-right">
                    <select id="liveGateSelect" class="camera-gate-select" aria-label="Select Gate">
                        @forelse($gates as $gate)
                            <option value="{{ $gate->id }}" {{ $gate->isOnline() ? '' : '' }}>
                                {{ $gate->name }} ({{ strtoupper($gate->status) }})
                            </option>
                        @empty
                            <option value="">Default Main Gate</option>
                        @endforelse
                    </select>

                    <span class="status-pill online" id="cameraStatusPill">
                        <i class="fa-solid fa-circle"></i>
                        <span id="cameraStatusText">Standby</span>
                    </span>
                </div>
            </div>

            <div class="camera-screen">
                <video id="liveCameraVideo" class="camera-video" autoplay playsinline muted></video>
                <canvas id="liveCameraCanvas" style="display: none;"></canvas>
                <img id="cameraPreview" class="camera-preview" alt="Selected plate image">
                <div class="scan-overlay" id="scanOverlay"><div class="scan-line"></div></div>
                <input type="file" id="cameraFileInput" accept="image/jpeg,image/png,image/webp" style="display: none;">

                <div class="camera-top-label">
                    <span class="camera-top-pill">
                        <span class="camera-live-dot" id="cameraLiveDot"></span>
                        <span id="cameraFeedLabel">ENTRANCE CAMERA • STANDBY</span>
                    </span>

                    <span class="camera-processing-badge" id="cameraProcessingBadge">
                        <i class="fa-solid fa-spinner fa-spin"></i>
                        <span>Scanning plate...</span>
                    </span>
                </div>

                <div class="camera-placeholder" id="cameraPlaceholder">
                    <i class="fa-solid fa-camera" id="cameraPlaceholderIcon"></i>
                    <h3 id="cameraPlaceholderTitle">Live Camera Ready</h3>
                    <p id="cameraPlaceholderMessage" style="display:none;"></p>
                </div>

                <div class="camera-controls-bar">
                    <div class="camera-btn-group">
                        <button type="button" class="cam-btn primary" id="toggleCameraBtn">
                            <i class="fa-solid fa-video"></i>
                            <span>Start Camera</span>
                        </button>

                        <button type="button" class="cam-btn" id="retryCameraBtn" style="display: none;">
                            <i class="fa-solid fa-rotate-right"></i>
                            <span>Retry Camera</span>
                        </button>

                        <button type="button" class="cam-btn" id="uploadImageBtn">
                            <i class="fa-solid fa-upload"></i>
                            <span>Upload Image</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Inline Recognition & Decision Output --}}
            <div class="camera-result-bar" id="cameraResultBar">
                <div class="result-top-row">
                    <div class="result-plate-group">
                        <span class="plate-badge" id="resultPlateBadge">AWAITING SCAN</span>
                        <span class="result-confidence" id="resultConfidence">Confidence: —</span>
                        <span class="result-source-tag real" id="resultSourceTag" style="display: none;">Plate Recognizer AI</span>
                    </div>

                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="status-pill review" id="resultDecisionPill">IDLE</span>
                        <button type="button" class="result-retry-btn" id="retryApiBtn" style="display: none;">
                            <i class="fa-solid fa-rotate-right"></i> Retry
                        </button>
                    </div>
                </div>

                <div class="result-detail-row">
                    <span id="resultMessage"></span>
                    <span class="result-hardware-note" id="resultHardwareNote">Barrier: Idle</span>
                </div>
            </div>
        </div>

        {{-- 2. Activity Analytics (Right) --}}
        <div class="dashboard-panel">
            <div class="panel-header">
                <div class="panel-title">
                    <i class="fa-solid fa-chart-line"></i>
                    Activity Analytics
                </div>
                <a href="{{ route('reports.index') }}" class="panel-link">Full reports</a>
            </div>

            <div class="panel-body">
                <div class="chart-container">
                    <canvas id="accessTrendChart"></canvas>
                </div>
            </div>
        </div>

    </section>

    {{-- 3. Recent Vehicle Entries (Below) --}}
    <section class="dashboard-panel">
        <div class="panel-header">
            <div class="panel-title">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Recent Vehicle Entries
            </div>
            <a href="{{ route('logs.index') }}" class="panel-link">View all logs</a>
        </div>

        <div class="dashboard-table-wrap">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Registration</th>
                        <th>Vehicle &amp; Owner</th>
                        <th>Gate</th>
                        <th>Timestamp</th>
                        <th>Decision</th>
                    </tr>
                </thead>

                <tbody id="recentEntriesBody">
                    @forelse($recentLogs as $log)
                        <tr>
                            <td>
                                <span class="plate-badge">
                                    {{ $log->plate_number ?: ($log->vehicle?->plate_number ?? 'UNKNOWN') }}
                                </span>
                                @if(!is_null($log->confidence))
                                    <span class="log-subtext">
                                        {{ number_format($log->confidence, 1) }}% confidence
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="log-owner">
                                    {{ $log->vehicle?->owner_name ?? 'Unregistered Vehicle' }}
                                </span>
                                <span class="log-subtext">
                                    {{ $log->vehicle?->vehicle_type ?? '—' }}
                                </span>
                            </td>

                            <td>
                                {{ $log->gate?->name ?? 'Main Gate' }}
                            </td>

                            <td>
                                <span class="log-time">
                                    {{ $log->created_at?->format('d M Y, H:i') ?? '—' }}
                                </span>
                                <span class="log-subtext">
                                    {{ $log->created_at?->diffForHumans() ?? '' }}
                                </span>
                            </td>

                            <td>
                                @if($log->isGranted())
                                    <span class="status-pill granted">Granted</span>
                                @elseif($log->isDenied())
                                    <span class="status-pill denied">Denied</span>
                                @else
                                    <span class="status-pill review">Review</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="fa-regular fa-folder-open"></i>
                                    No vehicle access records available yet.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
    // --------------------------------------------------
    // 1. ACTIVITY ANALYTICS CHART
    // --------------------------------------------------
    const chartLabels = @json($chartData['labels'] ?? []);
    const grantedData = @json($chartData['granted'] ?? []);
    const deniedData = @json($chartData['denied'] ?? []);
    const reviewData = @json($chartData['review'] ?? []);

    const trendCanvas = document.getElementById('accessTrendChart');
    let trendChart = null;

    if (trendCanvas && typeof Chart !== 'undefined') {
        trendChart = new Chart(trendCanvas, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [
                    {
                        label: 'Granted',
                        data: grantedData,
                        borderColor: '#1f5e3b',
                        backgroundColor: 'rgba(31, 94, 59, 0.12)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2.2,
                        pointRadius: 3.5,
                        pointHoverRadius: 5
                    },
                    {
                        label: 'Denied',
                        data: deniedData,
                        borderColor: '#9a5252',
                        backgroundColor: 'rgba(154, 82, 82, 0.08)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 5
                    },
                    {
                        label: 'Review',
                        data: reviewData,
                        borderColor: '#c9971a',
                        backgroundColor: 'rgba(201, 151, 26, 0.10)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 7,
                            padding: 18,
                            color: '#6f7c7a',
                            font: { size: 11 }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#899491',
                            font: { size: 10.5 }
                        },
                        border: { display: false }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#edf0ee' },
                        ticks: {
                            precision: 0,
                            color: '#899491',
                            font: { size: 10.5 }
                        },
                        border: { display: false }
                    }
                }
            }
        });
    }

    // --------------------------------------------------
    // 2. LIVE CAMERA RECOGNITION CONTROLLER (IN-DASHBOARD)
    //    Webcam capture + image upload / drag-and-drop
    // --------------------------------------------------
    (function () {
        const recognitionUrl = @json(route('recognition.process'));
        const liveFeedUrl = @json(route('dashboard.live-feed'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const captureIntervalMs = 5000;
        const duplicateCooldownMs = {{ (int) config('services.plate_recognizer.duplicate_cooldown_seconds', 15) }} * 1000;
        const idleMessage = '';

        const video = document.getElementById('liveCameraVideo');
        const canvas = document.getElementById('liveCameraCanvas');
        const gateSelect = document.getElementById('liveGateSelect');

        const toggleCameraBtn = document.getElementById('toggleCameraBtn');
        const retryCameraBtn = document.getElementById('retryCameraBtn');
        const retryApiBtn = document.getElementById('retryApiBtn');

        const statusPill = document.getElementById('cameraStatusPill');
        const statusText = document.getElementById('cameraStatusText');
        const liveDot = document.getElementById('cameraLiveDot');
        const feedLabel = document.getElementById('cameraFeedLabel');
        const processingBadge = document.getElementById('cameraProcessingBadge');

        const placeholder = document.getElementById('cameraPlaceholder');
        const placeholderIcon = document.getElementById('cameraPlaceholderIcon');
        const placeholderTitle = document.getElementById('cameraPlaceholderTitle');
        const placeholderMsg = document.getElementById('cameraPlaceholderMessage');

        const resultPlate = document.getElementById('resultPlateBadge');
        const resultConfidence = document.getElementById('resultConfidence');
        const resultSourceTag = document.getElementById('resultSourceTag');
        const resultDecisionPill = document.getElementById('resultDecisionPill');
        const resultMessage = document.getElementById('resultMessage');
        const resultHardwareNote = document.getElementById('resultHardwareNote');
        const recentEntriesBody = document.getElementById('recentEntriesBody');

        const cameraScreen = document.querySelector('#liveCameraPanel .camera-screen');
        const fileInput = document.getElementById('cameraFileInput');
        const uploadImageBtn = document.getElementById('uploadImageBtn');
        const previewImg = document.getElementById('cameraPreview');

        let mediaStream = null;
        let autoTimer = null;
        let isProcessing = false;
        let pauseAutoOnFatalApiError = false;
        let lastCapturedPlate = null;
        let lastCapturedAt = 0;
        let previewUrl = null;

        function clearPreview() {
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }
            previewImg.style.display = 'none';
            previewImg.removeAttribute('src');
        }

        function showPreview(url) {
            previewUrl = url;
            previewImg.src = url;
            previewImg.style.display = 'block';
            placeholder.style.display = 'none';
            video.style.display = 'none';
        }

        function setCameraStatus(state, label, feedTitle) {
            statusText.textContent = label;
            feedLabel.textContent = feedTitle || ('ENTRANCE CAMERA • ' + label.toUpperCase());

            statusPill.className = 'status-pill ' + (state === 'error' ? 'offline' : state === 'paused' ? 'review' : 'online');
            liveDot.className = 'camera-live-dot' + (state === 'live' ? ' active' : state === 'error' ? ' error' : '');
        }

        function showPlaceholder(iconClass, title, message, showRetry) {
            clearPreview();
            video.style.display = 'none';
            placeholder.style.display = 'block';
            placeholderIcon.className = iconClass;
            placeholderTitle.textContent = title;
            placeholderMsg.textContent = message || '';
            placeholderMsg.style.display = message ? 'block' : 'none';
            retryCameraBtn.style.display = showRetry ? 'inline-flex' : 'none';
        }

        function showProcessing(active) {
            cameraScreen.classList.toggle('scanning', active);
            processingBadge.classList.toggle('visible', active);
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        function setDecisionDisplay(opts) {
            resultPlate.textContent = opts.plate || 'NO PLATE';
            resultConfidence.textContent = opts.confidence !== null && opts.confidence !== undefined
                ? 'Confidence: ' + Number(opts.confidence).toFixed(1) + '%'
                : 'Confidence: —';

            if (opts.sourceTag) {
                resultSourceTag.style.display = 'inline-flex';
                resultSourceTag.className = 'result-source-tag ' + opts.sourceClass;
                resultSourceTag.textContent = opts.sourceTag;
            } else {
                resultSourceTag.style.display = 'none';
            }

            resultDecisionPill.className = 'status-pill ' + (opts.decisionClass || 'review');
            resultDecisionPill.textContent = opts.decisionLabel || 'IDLE';

            resultMessage.textContent = opts.message || '';
            resultHardwareNote.textContent = opts.hardwareMessage || 'Barrier: Closed';
            retryApiBtn.style.display = opts.showRetry ? 'inline-flex' : 'none';
        }

        function stopCamera(keepErrorMessage = false) {
            if (autoTimer) {
                clearInterval(autoTimer);
                autoTimer = null;
            }

            if (mediaStream) {
                mediaStream.getTracks().forEach(track => track.stop());
                mediaStream = null;
            }

            video.srcObject = null;
            toggleCameraBtn.innerHTML = '<i class="fa-solid fa-video"></i><span>Start Camera</span>';
            toggleCameraBtn.classList.remove('stop');
            toggleCameraBtn.classList.add('primary');

            if (!keepErrorMessage) {
                setCameraStatus('standby', 'Standby', 'ENTRANCE CAMERA • STANDBY');
                showPlaceholder(
                    'fa-solid fa-camera',
                    'Live Camera Ready',
                    idleMessage,
                    false
                );
            }
        }

        async function startCamera() {
            pauseAutoOnFatalApiError = false;
            retryApiBtn.style.display = 'none';
            retryCameraBtn.style.display = 'none';

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                setCameraStatus('error', 'Unavailable', 'CAMERA UNAVAILABLE');
                showPlaceholder(
                    'fa-solid fa-video-slash',
                    'Camera Unavailable',
                    'Browser camera access requires HTTPS or localhost with a supported webcam device.',
                    true
                );
                return;
            }

            try {
                mediaStream = await navigator.mediaDevices.getUserMedia({
                    video: { width: { ideal: 1280 }, height: { ideal: 720 }, facingMode: 'environment' },
                    audio: false
                });

                video.srcObject = mediaStream;
                await video.play();

                clearPreview();
                placeholder.style.display = 'none';
                video.style.display = 'block';

                // Detect camera disconnect
                const videoTrack = mediaStream.getVideoTracks()[0];
                if (videoTrack) {
                    videoTrack.addEventListener('ended', function () {
                        stopCamera(true);
                        setCameraStatus('error', 'Disconnected', 'CAMERA DISCONNECTED');
                        showPlaceholder(
                            'fa-solid fa-plug-circle-xmark',
                            'Camera Disconnected',
                            'The webcam stopped transmitting. Reconnect your camera and click Retry Camera.',
                            true
                        );
                        setDecisionDisplay({
                            plate: 'CAMERA OFFLINE',
                            confidence: null,
                            sourceTag: 'Device Disconnected',
                            sourceClass: 'err',
                            decisionLabel: 'OFFLINE',
                            decisionClass: 'denied',
                            message: 'Camera stream interrupted. Waiting for operator recovery.',
                            hardwareMessage: 'Barrier: Locked (Fail-safe)',
                            showRetry: false
                        });
                    });
                }

                toggleCameraBtn.innerHTML = '<i class="fa-solid fa-stop"></i><span>Stop Camera</span>';
                toggleCameraBtn.classList.remove('primary');
                toggleCameraBtn.classList.add('stop');

                setCameraStatus('live', 'Live', 'ENTRANCE CAMERA • LIVE');

                // Start automatic periodic capture
                autoTimer = setInterval(function () {
                    if (!pauseAutoOnFatalApiError) {
                        captureAndRecognize(false);
                    }
                }, captureIntervalMs);

                // Trigger initial frame check shortly after video stabilizes
                setTimeout(function () {
                    if (mediaStream && !pauseAutoOnFatalApiError) {
                        captureAndRecognize(false);
                    }
                }, 1200);
            } catch (err) {
                stopCamera(true);
                const name = err?.name || '';

                if (name === 'NotAllowedError' || name === 'PermissionDeniedError') {
                    setCameraStatus('error', 'Permission Denied', 'CAMERA PERMISSION DENIED');
                    showPlaceholder(
                        'fa-solid fa-ban',
                        'Camera Permission Denied',
                        'Camera access was blocked. Allow camera permissions in your browser and click Retry Camera.',
                        true
                    );
                } else {
                    setCameraStatus('error', 'Unavailable', 'CAMERA UNAVAILABLE');
                    showPlaceholder(
                        'fa-solid fa-video-slash',
                        'Camera Unavailable',
                        'No webcam was found or it is currently in use by another application.',
                        true
                    );
                }
            }
        }

        async function captureAndRecognize(manualTrigger = false) {
            if (isProcessing || !mediaStream) {
                return;
            }

            const track = mediaStream.getVideoTracks()[0];
            if (!track || track.readyState !== 'live') {
                stopCamera(true);
                setCameraStatus('error', 'Disconnected', 'CAMERA DISCONNECTED');
                showPlaceholder(
                    'fa-solid fa-plug-circle-xmark',
                    'Camera Disconnected',
                    'Camera stream is no longer active. Click Retry Camera to reconnect.',
                    true
                );
                return;
            }

            if (!video.videoWidth || !video.videoHeight) {
                return;
            }

            if (manualTrigger) {
                pauseAutoOnFatalApiError = false;
            }

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            const imageBase64 = canvas.toDataURL('image/jpeg', 0.88);

            await sendRecognitionRequest({
                image_base64: imageBase64,
                gate_id: gateSelect.value || null
            });
        }

        async function sendRecognitionRequest(payload, isUpload = false) {
            isProcessing = true;
            showProcessing(true);

            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 20000);

            try {
                const isForm = payload instanceof FormData;
                const headers = {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                };
                if (!isForm) {
                    headers['Content-Type'] = 'application/json';
                }

                const response = await fetch(recognitionUrl, {
                    method: 'POST',
                    headers: headers,
                    body: isForm ? payload : JSON.stringify(payload),
                    signal: controller.signal
                });

                clearTimeout(timeoutId);

                const data = await response.json().catch(() => null);

                if (!data) {
                    throw new Error('Unexpected server response (' + response.status + ').');
                }

                // Error cases (API unavailable, auth, quota, unconfigured, DB error)
                if (!response.ok || data.success === false) {
                    const errType = data.error_type || 'unavailable';
                    const isAuthOrConfig = errType === 'auth' || errType === 'unconfigured';

                    if (isAuthOrConfig) {
                        pauseAutoOnFatalApiError = true;
                    }

                    setDecisionDisplay({
                        plate: errType === 'database' ? 'DB ERROR' : 'API ERROR',
                        confidence: null,
                        sourceTag: errType === 'auth'
                            ? 'API Auth Error'
                            : errType === 'quota'
                                ? 'API Quota Exceeded'
                                : errType === 'unconfigured'
                                    ? 'API Not Configured'
                                    : errType === 'database'
                                        ? 'Database Error'
                                        : 'API Unavailable',
                        sourceClass: 'err',
                        decisionLabel: 'ERROR',
                        decisionClass: 'denied',
                        message: data.message || 'Recognition failed safely.',
                        hardwareMessage: data.hardware?.message || 'Fail-safe: barrier remains closed.',
                        showRetry: !isUpload
                    });
                    return;
                }

                // No plate detected in frame / image
                if (data.status === 'no_plate' || !data.detected) {
                    setDecisionDisplay({
                        plate: 'NO PLATE',
                        confidence: null,
                        sourceTag: 'Plate Recognizer AI',
                        sourceClass: 'real',
                        decisionLabel: 'SCANNING',
                        decisionClass: 'review',
                        message: isUpload
                            ? 'No plate detected in the selected image. Try another image.'
                            : 'No plate detected — waiting for next capture.',
                        hardwareMessage: 'Barrier unchanged.',
                        showRetry: false
                    });
                    return;
                }

                // Plate detected & evaluated (or duplicate suppressed)
                pauseAutoOnFatalApiError = false;
                const decision = (data.decision || 'REVIEW').toUpperCase();
                const decisionClass = decision === 'GRANTED' ? 'granted' : decision === 'DENIED' ? 'denied' : 'review';

                const isDemo = Boolean(data.is_simulated);
                const sourceTag = isDemo ? 'Simulated Demo (Not Live AI)' : 'Plate Recognizer AI';
                const sourceClass = isDemo ? 'demo' : 'real';

                const nowMs = Date.now();
                const clientDuplicate = !isDemo && lastCapturedPlate === data.plate_number && (nowMs - lastCapturedAt) < duplicateCooldownMs && data.duplicate_suppressed;
                if (!data.duplicate_suppressed && !isDemo) {
                    lastCapturedPlate = data.plate_number;
                    lastCapturedAt = nowMs;
                }

                let messageText = data.reason || '';
                if (data.vehicle && data.vehicle.owner_name) {
                    messageText = data.vehicle.owner_name + ' • ' + messageText;
                }
                if (data.duplicate_suppressed || clientDuplicate) {
                    messageText = 'Duplicate capture ignored (' + (data.cooldown_seconds || 15) + 's cooldown) • ' + messageText;
                } else if (decision === 'REVIEW') {
                    messageText = 'Operator verification required • ' + messageText;
                }

                setDecisionDisplay({
                    plate: data.plate_number,
                    confidence: data.confidence,
                    sourceTag: sourceTag,
                    sourceClass: sourceClass,
                    decisionLabel: decision,
                    decisionClass: decisionClass,
                    message: messageText,
                    hardwareMessage: data.hardware?.message || 'No hardware action taken.',
                    showRetry: false
                });

                if (!data.duplicate_suppressed) {
                    await refreshDashboardData();
                }
            } catch (err) {
                clearTimeout(timeoutId);
                const isTimeout = err?.name === 'AbortError';
                setDecisionDisplay({
                    plate: 'NETWORK ERROR',
                    confidence: null,
                    sourceTag: isTimeout ? 'Request Timeout' : 'Network Error',
                    sourceClass: 'err',
                    decisionLabel: 'RETRY',
                    decisionClass: 'review',
                    message: isTimeout
                        ? 'Recognition request timed out. Please try again.'
                        : ('Network interruption: ' + (err?.message || 'Unable to reach server.')),
                    hardwareMessage: 'Fail-safe: barrier remains closed.',
                    showRetry: !isUpload
                });
            } finally {
                isProcessing = false;
                showProcessing(false);
            }
        }

        async function refreshDashboardData() {
            try {
                const res = await fetch(liveFeedUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) return;
                const data = await res.json();

                // Update Recent Vehicle Entries table
                if (recentEntriesBody && Array.isArray(data.recent_logs)) {
                    if (data.recent_logs.length === 0) {
                        recentEntriesBody.innerHTML = '<tr><td colspan="5"><div class="empty-state"><i class="fa-regular fa-folder-open"></i>No vehicle access records available yet.</div></td></tr>';
                    } else {
                        recentEntriesBody.innerHTML = data.recent_logs.map(function (log) {
                            const resUpper = (log.result || 'REVIEW').toUpperCase();
                            const pillClass = resUpper === 'GRANTED' ? 'granted' : resUpper === 'DENIED' ? 'denied' : 'review';
                            const pillLabel = resUpper === 'GRANTED' ? 'Granted' : resUpper === 'DENIED' ? 'Denied' : 'Review';
                            const confHtml = log.confidence !== null && log.confidence !== undefined
                                ? '<span class="log-subtext">' + Number(log.confidence).toFixed(1) + '% confidence</span>'
                                : '';

                            return '<tr>'
                                + '<td><span class="plate-badge">' + escapeHtml(log.plate_number) + '</span>' + confHtml + '</td>'
                                + '<td><span class="log-owner">' + escapeHtml(log.owner_name) + '</span><span class="log-subtext">' + escapeHtml(log.vehicle_type) + '</span></td>'
                                + '<td>' + escapeHtml(log.gate_name) + '</td>'
                                + '<td><span class="log-time">' + escapeHtml(log.formatted_time) + '</span><span class="log-subtext">' + escapeHtml(log.diff_for_humans) + '</span></td>'
                                + '<td><span class="status-pill ' + pillClass + '">' + pillLabel + '</span></td>'
                                + '</tr>';
                        }).join('');
                    }
                }

                // Update Activity Analytics chart
                if (trendChart && data.chart_data) {
                    trendChart.data.labels = data.chart_data.labels || [];
                    trendChart.data.datasets[0].data = data.chart_data.granted || [];
                    trendChart.data.datasets[1].data = data.chart_data.denied || [];
                    trendChart.data.datasets[2].data = data.chart_data.review || [];
                    trendChart.update();
                }
            } catch (e) {
                // Silent background refresh failure does not interrupt camera monitoring
            }
        }

        // ---------- Image upload / drag-and-drop inside the camera panel ----------

        function rejectFile(msg) {
            setDecisionDisplay({
                plate: 'INVALID FILE',
                confidence: null,
                sourceTag: 'Unsupported Image',
                sourceClass: 'err',
                decisionLabel: 'ERROR',
                decisionClass: 'denied',
                message: msg,
                hardwareMessage: 'Barrier unchanged.',
                showRetry: false
            });
        }

        function handleImageFile(file) {
            if (!file || isProcessing) return;

            if (['image/jpeg', 'image/png', 'image/webp'].indexOf(file.type) === -1) {
                rejectFile('Please select a JPG, PNG or WEBP image.');
                return;
            }
            if (file.size > 10 * 1024 * 1024) {
                rejectFile('Image is larger than 10MB.');
                return;
            }

            // Pause live webcam capture while a chosen image is being scanned
            if (mediaStream) {
                stopCamera(false);
            }

            clearPreview();
            showPreview(URL.createObjectURL(file));
            retryCameraBtn.style.display = 'none';
            setCameraStatus('standby', 'Image Loaded', 'ENTRANCE CAMERA • IMAGE UPLOAD');

            const fd = new FormData();
            fd.append('image', file);
            if (gateSelect.value) {
                fd.append('gate_id', gateSelect.value);
            }

            sendRecognitionRequest(fd, true);
        }

        cameraScreen.addEventListener('click', function (e) {
            // Ignore clicks on the control bar; ignore while the live webcam is showing
            if (e.target.closest('.camera-controls-bar') || mediaStream) return;
            fileInput.click();
        });

        uploadImageBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            fileInput.click();
        });

        fileInput.addEventListener('change', function () {
            handleImageFile(fileInput.files[0]);
            fileInput.value = '';
        });

        ['dragenter', 'dragover'].forEach(function (evt) {
            cameraScreen.addEventListener(evt, function (e) {
                e.preventDefault();
                cameraScreen.classList.add('drag-over');
            });
        });

        ['dragleave', 'drop'].forEach(function (evt) {
            cameraScreen.addEventListener(evt, function (e) {
                e.preventDefault();
                cameraScreen.classList.remove('drag-over');
            });
        });

        cameraScreen.addEventListener('drop', function (e) {
            const file = e.dataTransfer && e.dataTransfer.files ? e.dataTransfer.files[0] : null;
            handleImageFile(file);
        });

        // ---------- Event bindings ----------

        toggleCameraBtn.addEventListener('click', function () {
            if (mediaStream) {
                stopCamera(false);
            } else {
                startCamera();
            }
        });

        retryCameraBtn.addEventListener('click', function () {
            startCamera();
        });

        retryApiBtn.addEventListener('click', function () {
            pauseAutoOnFatalApiError = false;
            if (mediaStream) {
                captureAndRecognize(true);
            } else {
                startCamera();
            }
        });

        // Clean up webcam stream on unload
        window.addEventListener('beforeunload', function () {
            stopCamera(true);
        });
    })();
</script>
@endpush