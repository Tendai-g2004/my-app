<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartGate Access Control Audit Report ({{ $startDate }} to {{ $endDate }})</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, sans-serif;
        }

        body {
            background-color: #f1f5f9;
            color: #0f172a;
            padding: 30px;
        }

        .report-page {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 20px;
            margin-bottom: 24px;
        }

        .brand-title {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        .meta-box {
            text-align: right;
            font-size: 12px;
            color: #64748b;
            line-height: 1.5;
        }

        .kpi-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .kpi-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px;
            text-align: center;
        }

        .kpi-num {
            font-size: 22px;
            font-weight: 800;
            margin-top: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 30px;
        }

        th {
            background: #f1f5f9;
            border-bottom: 2px solid #cbd5e1;
            padding: 10px 12px;
            text-align: left;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            font-size: 11px;
        }

        td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #1e293b;
        }

        .plate-box {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            border: 1px solid #000;
            padding: 2px 6px;
            border-radius: 4px;
            background: #ffffff;
            display: inline-block;
        }

        .print-btn-bar {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn-print {
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
        }

        .footer-signature {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px dashed #cbd5e1;
            font-size: 12px;
            color: #64748b;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .report-page {
                box-shadow: none;
                padding: 20px;
                max-width: 100%;
            }
            .print-btn-bar {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="print-btn-bar">
        <button onclick="window.print()" class="btn-print">
            <i class="fa-solid fa-print"></i> Print / Save as PDF
        </button>
    </div>

    <div class="report-page">
        <!-- Header -->
        <div class="report-header">
            <div>
                <div class="brand-title">🛡️ SMARTGATE SECURITY</div>
                <div style="font-size: 13px; color: #475569; margin-top: 4px;">AI Vehicle Access Control System</div>
                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">Official Security Operations & Access Audit Report</div>
            </div>
            <div class="meta-box">
                <div><strong>Period:</strong> {{ $startDate }} to {{ $endDate }}</div>
                <div><strong>Generated:</strong> {{ now()->format('M d, Y H:i:s') }}</div>
                <div><strong>Officer in Charge:</strong> {{ auth()->user()->name ?? 'Administrator' }}</div>
            </div>
        </div>

        <!-- Executive KPI Row -->
        <div class="kpi-row">
            <div class="kpi-box">
                <div style="font-size: 11px; font-weight: 600; color: #64748b;">TOTAL SCANS</div>
                <div class="kpi-num" style="color: #0f172a;">{{ $totalScans }}</div>
            </div>
            <div class="kpi-box">
                <div style="font-size: 11px; font-weight: 600; color: #10b981;">GRANTED</div>
                <div class="kpi-num" style="color: #10b981;">{{ $grantedScans }}</div>
            </div>
            <div class="kpi-box">
                <div style="font-size: 11px; font-weight: 600; color: #ef4444;">DENIED</div>
                <div class="kpi-num" style="color: #ef4444;">{{ $deniedScans }}</div>
            </div>
            <div class="kpi-box">
                <div style="font-size: 11px; font-weight: 600; color: #f59e0b;">REVIEW</div>
                <div class="kpi-num" style="color: #f59e0b;">{{ $reviewScans }}</div>
            </div>
        </div>

        <!-- Table of Access Records -->
        <h4 style="font-size: 14px; text-transform: uppercase; color: #0f172a; margin-bottom: 10px;">
            Access Log Audit Records (Recent Sample)
        </h4>

        <table>
            <thead>
                <tr>
                    <th>Date / Time</th>
                    <th>Plate Number</th>
                    <th>Vehicle / Owner</th>
                    <th>Gate Point</th>
                    <th>Result</th>
                    <th>Confidence</th>
                    <th>Decision Reason</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
                        <td><span class="plate-box">{{ $log->plate_number }}</span></td>
                        <td>{{ $log->vehicle?->owner_name ?? 'Unregistered' }}</td>
                        <td>{{ $log->gate?->name ?? 'Main Gate' }}</td>
                        <td style="font-weight: 700; color: {{ $log->isGranted() ? '#10b981' : ($log->isDenied() ? '#ef4444' : '#f59e0b') }};">
                            {{ $log->result }}
                        </td>
                        <td>{{ $log->confidence }}%</td>
                        <td>{{ $log->decision_reason }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #94a3b8; padding: 20px;">No entries recorded in selected period.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Sign-off Block -->
        <div class="footer-signature">
            <div>
                Security Officer Signature: _______________________<br>
                Name: {{ auth()->user()->name ?? 'Administrator' }}
            </div>
            <div style="text-align: right;">
                System Verification Signature: _______________________<br>
                SmartGate Automated Audit Hash: {{ md5(time() . ($startDate ?? '')) }}
            </div>
        </div>
    </div>

</body>
</html>
