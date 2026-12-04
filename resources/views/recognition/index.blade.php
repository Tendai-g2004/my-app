@extends('layouts.app')

@section('title', 'AI Number Plate Recognition')
@section('page-title', 'AI License Plate Recognition & Access Control')

@section('content')
<style>
    .recognition-layout {
        display: grid;
        grid-template-columns: 1.15fr 1.35fr;
        gap: 24px;
    }

    @media (max-width: 992px) {
        .recognition-layout {
            grid-template-columns: 1fr;
        }
    }

    /* Drag and Drop Zone */
    .dropzone-container {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        background: #f8fafc;
        padding: 30px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }

    .dropzone-container:hover, .dropzone-container.dragover {
        border-color: #2563eb;
        background: #eff6ff;
    }

    .dropzone-icon {
        width: 56px;
        height: 56px;
        background: #e2e8f0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 22px;
        color: #475569;
        transition: all 0.2s ease;
    }

    .dropzone-container:hover .dropzone-icon {
        background: #2563eb;
        color: #ffffff;
    }

    /* Webcam Capture Box */
    .webcam-box {
        position: relative;
        background: #0f172a;
        border-radius: 10px;
        overflow: hidden;
        height: 220px;
        display: none;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
    }

    .webcam-video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Access Decision Hero Banner */
    .decision-banner {
        border-radius: 12px;
        padding: 24px;
        text-align: center;
        color: #ffffff;
        margin-bottom: 20px;
        animation: scaleIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    }

    .decision-banner.granted {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
    }

    .decision-banner.denied {
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
    }

    .decision-banner.review {
        background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
    }

    .decision-icon {
        font-size: 48px;
        margin-bottom: 8px;
    }

    .decision-status-title {
        font-size: 26px;
        font-weight: 800;
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }

    .decision-reason-text {
        font-size: 14px;
        margin-top: 6px;
        opacity: 0.95;
        font-weight: 500;
    }

    /* Result Details Card */
    .result-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }

    .info-tile {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 16px;
    }

    .info-tile-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }

    .info-tile-value {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
    }

    /* Progress bar for confidence */
    .confidence-meter {
        height: 10px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
        margin-top: 6px;
    }

    .confidence-fill {
        height: 100%;
        border-radius: 999px;
        transition: width 0.5s ease;
    }

    /* Sample test triggers */
    .sample-pill-btn {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }

    .sample-pill-btn:hover {
        background: #e2e8f0;
        border-color: #94a3b8;
    }

    @keyframes scaleIn {
        from { transform: scale(0.96); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
</style>

<div class="recognition-layout">
    <!-- LEFT PANEL: Image Input & Scanning Trigger -->
    <div>
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa-solid fa-camera-retro" style="color: #2563eb;"></i>
                    <span>Plate Detection Scanner</span>
                </div>
                <span class="badge badge-info">AI OCR Engine</span>
            </div>

            <div class="card-body">
                <!-- Recognition Form -->
                <form id="recognitionForm" action="{{ route('recognition.process') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Gate Selection -->
                    <div style="margin-bottom: 18px;">
                        <label class="form-label" for="gate_id">Select Verification Gate Point</label>
                        <select id="gate_id" name="gate_id" class="form-select">
                            @foreach($gates as $gate)
                                <option value="{{ $gate->id }}" {{ $loop->first ? 'selected' : '' }}>
                                    {{ $gate->name }} ({{ $gate->location }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Webcam Live Preview Area -->
                    <div id="webcamContainer" class="webcam-box">
                        <video id="webcamVideo" class="webcam-video" autoplay playsinline></video>
                        <canvas id="webcamCanvas" style="display: none;"></canvas>
                    </div>

                    <input type="hidden" name="image_base64" id="imageBase64">

                    <!-- Drag and Drop Box -->
                    <div style="margin-bottom: 20px;">
                        <label class="form-label">Vehicle Plate Image (JPG, PNG, WEBP)</label>
                        <div class="dropzone-container" id="dropzoneBox" onclick="document.getElementById('plateImageInput').click();">
                            <input type="file" id="plateImageInput" name="image" accept="image/jpeg,image/png,image/jpg,image/webp" style="display: none;">
                            <div class="dropzone-icon">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </div>
                            <div style="font-size: 14px; font-weight: 600; color: #0f172a;" id="dropzoneLabel">
                                Click or drag image here to scan
                            </div>
                            <div style="font-size: 12px; color: #94a3b8; margin-top: 4px;">
                                High-resolution license plate snapshot (max 10MB)
                            </div>
                            <div id="filePreviewName" style="margin-top: 8px; font-size: 12px; font-weight: 600; color: #2563eb; display: none;"></div>
                        </div>
                    </div>

                    <!-- Scan & Camera Toggle Buttons -->
                    <div style="display: flex; gap: 10px; margin-bottom: 20px;">
                        <button type="button" id="webcamToggleBtn" class="btn btn-secondary" style="flex: 1;">
                            <i class="fa-solid fa-video"></i> Live Camera
                        </button>
                        <button type="submit" id="analyzeSubmitBtn" class="btn btn-primary" style="flex: 1.5;">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> Process Recognition
                        </button>
                    </div>
                </form>

                <!-- Fast Test Triggers Section -->
                <div style="border-top: 1px solid #e2e8f0; padding-top: 18px; margin-top: 10px;">
                    <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: #64748b; margin-bottom: 10px; letter-spacing: 0.05em;">
                        ⚡ Quick Scenario Verification (One-Click)
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        <!-- Active Vehicle -->
                        <form action="{{ route('recognition.process') }}" method="POST" style="display: inline;">
                            @csrf
                            <input type="hidden" name="simulated_plate" value="CAS-8821">
                            <input type="hidden" name="simulated_confidence" value="97.5">
                            <button type="submit" class="sample-pill-btn" style="color: #065f46; border-color: #a7f3d0; background: #ecfdf5;">
                                <i class="fa-solid fa-circle-check"></i> CAS-8821 (Active)
                            </button>
                        </form>

                        <!-- Another Active Vehicle -->
                        <form action="{{ route('recognition.process') }}" method="POST" style="display: inline;">
                            @csrf
                            <input type="hidden" name="simulated_plate" value="ABC-1234">
                            <input type="hidden" name="simulated_confidence" value="95.0">
                            <button type="submit" class="sample-pill-btn" style="color: #065f46; border-color: #a7f3d0; background: #ecfdf5;">
                                <i class="fa-solid fa-circle-check"></i> ABC-1234 (Active)
                            </button>
                        </form>

                        <!-- Inactive Registered Vehicle -->
                        <form action="{{ route('recognition.process') }}" method="POST" style="display: inline;">
                            @csrf
                            <input type="hidden" name="simulated_plate" value="BBR-3301">
                            <input type="hidden" name="simulated_confidence" value="93.0">
                            <button type="submit" class="sample-pill-btn" style="color: #991b1b; border-color: #fecaca; background: #fef2f2;">
                                <i class="fa-solid fa-circle-xmark"></i> BBR-3301 (Inactive)
                            </button>
                        </form>

                        <!-- Unregistered Vehicle -->
                        <form action="{{ route('recognition.process') }}" method="POST" style="display: inline;">
                            @csrf
                            <input type="hidden" name="simulated_plate" value="XYZ-9988">
                            <input type="hidden" name="simulated_confidence" value="94.0">
                            <button type="submit" class="sample-pill-btn" style="color: #991b1b; border-color: #fecaca; background: #fef2f2;">
                                <i class="fa-solid fa-ban"></i> XYZ-9988 (Unregistered)
                            </button>
                        </form>

                        <!-- Low Confidence Review -->
                        <form action="{{ route('recognition.process') }}" method="POST" style="display: inline;">
                            @csrf
                            <input type="hidden" name="simulated_plate" value="AF?-???">
                            <input type="hidden" name="simulated_confidence" value="45.0">
                            <button type="submit" class="sample-pill-btn" style="color: #92400e; border-color: #fde68a; background: #fffbeb;">
                                <i class="fa-solid fa-triangle-exclamation"></i> Low Conf (Review)
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT PANEL: Decision & Inspection Breakdown -->
    <div>
        @php
            $decision = session('decision_result');
        @endphp

        @if($decision)
            <div class="card">
                <div class="card-body">
                    <!-- Decision Banner -->
                    <div class="decision-banner {{ strtolower($decision['result']) }}">
                        <div class="decision-icon">
                            @if($decision['result'] === 'GRANTED')
                                <i class="fa-solid fa-circle-check"></i>
                            @elseif($decision['result'] === 'DENIED')
                                <i class="fa-solid fa-circle-xmark"></i>
                            @else
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            @endif
                        </div>
                        <div class="decision-status-title">
                            ACCESS {{ $decision['result'] }}
                        </div>
                        <div class="decision-reason-text">
                            {{ $decision['decision_reason'] }}
                        </div>
                    </div>

                    <!-- Plate & Confidence Row -->
                    <div class="result-info-grid">
                        <div class="info-tile">
                            <div class="info-tile-label">Detected Plate Number</div>
                            <div style="margin-top: 6px;">
                                <span class="plate-badge" style="font-size: 20px; padding: 6px 12px;">
                                    {{ $decision['plate_number'] }}
                                </span>
                            </div>
                        </div>

                        <div class="info-tile">
                            <div class="info-tile-label">AI Recognition Confidence</div>
                            <div class="info-tile-value" style="color: {{ $decision['confidence'] >= 60 ? '#10b981' : '#f59e0b' }};">
                                {{ number_format($decision['confidence'], 1) }}%
                            </div>
                            <div class="confidence-meter">
                                <div class="confidence-fill" style="width: {{ min(100, $decision['confidence']) }}%; background-color: {{ $decision['confidence'] >= 60 ? '#10b981' : '#f59e0b' }};"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Vehicle & Owner Breakdown -->
                    <div class="card" style="margin-bottom: 20px; border-color: #e2e8f0;">
                        <div class="card-header" style="padding: 12px 18px; background: #f8fafc;">
                            <span style="font-size: 13px; font-weight: 700; color: #334155;">
                                <i class="fa-solid fa-id-card" style="color: #2563eb;"></i> Authorized Database Match
                            </span>
                        </div>
                        <div class="card-body" style="padding: 16px 18px;">
                            @if($decision['vehicle'])
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                                    <div>
                                        <div style="font-size: 11px; color: #64748b;">Registered Owner</div>
                                        <div style="font-size: 15px; font-weight: 700; color: #0f172a; margin-top: 2px;">
                                            {{ $decision['vehicle']->owner_name }}
                                        </div>
                                    </div>
                                    <div>
                                        <div style="font-size: 11px; color: #64748b;">Vehicle Classification</div>
                                        <div style="font-size: 14px; font-weight: 600; color: #334155; margin-top: 2px;">
                                            {{ $decision['vehicle']->vehicle_type ?: 'Standard Vehicle' }}
                                        </div>
                                    </div>
                                    <div>
                                        <div style="font-size: 11px; color: #64748b;">System Account Status</div>
                                        <div style="margin-top: 4px;">
                                            @if($decision['vehicle']->isActive())
                                                <span class="badge badge-active">ACTIVE / AUTHORIZED</span>
                                            @else
                                                <span class="badge badge-inactive">INACTIVE / SUSPENDED</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div>
                                        <div style="font-size: 11px; color: #64748b;">Registration Date</div>
                                        <div style="font-size: 13px; color: #64748b; margin-top: 4px;">
                                            {{ $decision['vehicle']->created_at->format('M d, Y') }}
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div style="display: flex; align-items: center; gap: 12px; color: #ef4444;">
                                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 20px;"></i>
                                    <div>
                                        <div style="font-weight: 600; font-size: 14px;">Unregistered Vehicle</div>
                                        <div style="font-size: 12px; color: #64748b;">No matching vehicle record exists in the authorized database.</div>
                                    </div>
                                    <a href="{{ route('vehicles.create') }}?plate_number={{ $decision['plate_number'] }}" class="btn btn-secondary btn-sm" style="margin-left: auto;">
                                        Register Now
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Hardware Dispatch Status -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 16px; margin-bottom: 20px;">
                        <div style="font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 4px; display: flex; align-items: center; justify-content: space-between;">
                            <span><i class="fa-solid fa-microchip" style="color: #2563eb;"></i> Barrier Controller Integration:</span>
                            @if($decision['hardware']['dispatched'])
                                <span class="badge badge-success">DISPATCHED</span>
                            @else
                                <span class="badge badge-info">SOFTWARE ONLY</span>
                            @endif
                        </div>
                        <div style="font-size: 13px; color: #64748b; line-height: 1.4;">
                            {{ $decision['hardware']['message'] }}
                        </div>
                    </div>

                    <!-- Action Bar -->
                    <div style="display: flex; gap: 10px; justify-content: space-between; align-items: center;">
                        <a href="{{ route('logs.index') }}?search={{ $decision['plate_number'] }}" class="btn btn-secondary btn-sm">
                            <i class="fa-solid fa-list-check"></i> View Access Log
                        </a>

                        @if($decision['gate'])
                            <form action="{{ route('gates.open', $decision['gate']) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fa-solid fa-lock-open"></i> Override & Open {{ $decision['gate']->name }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <!-- Placeholder when no scan performed yet -->
            <div class="card" style="text-align: center; padding: 48px 24px;">
                <div style="width: 72px; height: 72px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 28px; color: #2563eb;">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 style="font-size: 18px; color: #0f172a; margin-bottom: 6px;">Awaiting Plate Input</h3>
                <p style="font-size: 13px; color: #64748b; max-width: 360px; margin: 0 auto 20px; line-height: 1.5;">
                    Upload an image or trigger one of the fast scenario buttons on the left to evaluate license plate recognition and access control decision rules.
                </p>
                <div style="display: inline-flex; align-items: center; gap: 8px; font-size: 12px; color: #94a3b8; background: #f8fafc; padding: 8px 14px; border-radius: 8px;">
                    <i class="fa-solid fa-circle-check" style="color: #10b981;"></i> Automatic Gate Verification Ready
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Drag and Drop & File Preview handling
    const dropzone = document.getElementById('dropzoneBox');
    const fileInput = document.getElementById('plateImageInput');
    const fileNameDisplay = document.getElementById('filePreviewName');
    const labelDisplay = document.getElementById('dropzoneLabel');

    if (dropzone && fileInput) {
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropzone.classList.add('dragover');
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropzone.classList.remove('dragover');
            });
        });

        dropzone.addEventListener('drop', (e) => {
            if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                fileInput.files = e.dataTransfer.files;
                showSelectedFile(fileInput.files[0]);
            }
        });

        fileInput.addEventListener('change', () => {
            if (fileInput.files && fileInput.files[0]) {
                showSelectedFile(fileInput.files[0]);
            }
        });
    }

    function showSelectedFile(file) {
        if (!fileNameDisplay || !labelDisplay) return;
        fileNameDisplay.style.display = 'block';
        fileNameDisplay.innerText = 'Selected: ' + file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
        labelDisplay.innerText = 'Image ready for AI recognition';
    }

    // HTML5 Webcam Stream handler
    const webcamBtn = document.getElementById('webcamToggleBtn');
    const webcamContainer = document.getElementById('webcamContainer');
    const webcamVideo = document.getElementById('webcamVideo');
    const webcamCanvas = document.getElementById('webcamCanvas');
    const imageBase64Input = document.getElementById('imageBase64');
    let stream = null;

    if (webcamBtn && webcamVideo) {
        webcamBtn.addEventListener('click', async function() {
            if (!stream) {
                try {
                    stream = await navigator.mediaDevices.getUserMedia({ video: { width: 1280, height: 720 } });
                    webcamVideo.srcObject = stream;
                    webcamContainer.style.display = 'flex';
                    webcamBtn.innerHTML = '<i class="fa-solid fa-camera"></i> Capture Frame';
                    webcamBtn.classList.remove('btn-secondary');
                    webcamBtn.classList.add('btn-success');
                } catch (err) {
                    alert('Camera access denied or unavailable: ' + err.message);
                }
            } else {
                // Snapshot from video feed
                webcamCanvas.width = webcamVideo.videoWidth;
                webcamCanvas.height = webcamVideo.videoHeight;
                const ctx = webcamCanvas.getContext('2d');
                ctx.drawImage(webcamVideo, 0, 0, webcamCanvas.width, webcamCanvas.height);
                const dataUrl = webcamCanvas.toDataURL('image/jpeg');
                imageBase64Input.value = dataUrl;

                // Stop stream
                stream.getTracks().forEach(track => track.stop());
                stream = null;
                webcamContainer.style.display = 'none';
                webcamBtn.innerHTML = '<i class="fa-solid fa-check"></i> Snapshot Captured';

                // Automatically submit the form
                document.getElementById('recognitionForm').submit();
            }
        });
    }
</script>
@endpush
@endsection
