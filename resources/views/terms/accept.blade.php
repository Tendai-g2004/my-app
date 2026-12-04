<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms and Conditions - SmartGate Security</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0a0f1d 0%, #0f172a 50%, #1e293b 100%);
            padding: 24px;
            color: #1e293b;
        }

        .terms-card {
            width: 100%;
            max-width: 720px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.1);
            overflow: hidden;
        }

        .terms-header {
            background-color: #0f172a;
            padding: 26px 32px;
            color: #ffffff;
            border-bottom: 1px solid #1e293b;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .terms-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .terms-badge-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #1f5e3b, #2e7d50);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .terms-header h1 {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .terms-header p {
            font-size: 13px;
            color: #94a3b8;
            margin-top: 3px;
        }

        .version-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(201, 151, 26, 0.18);
            border: 1px solid rgba(201, 151, 26, 0.45);
            color: #fcd34d;
            font-size: 12px;
            font-weight: 700;
        }

        .terms-body {
            padding: 28px 32px;
        }

        .alert-info {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }

        .alert-success {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }

        .terms-scroll-box {
            max-height: 330px;
            overflow-y: auto;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px 22px;
            background: #f8fafc;
            margin-bottom: 20px;
        }

        .terms-lead {
            font-size: 13.5px;
            color: #334155;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .terms-section {
            margin-bottom: 16px;
        }

        .terms-section:last-child {
            margin-bottom: 0;
        }

        .terms-section h4 {
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 5px;
        }

        .terms-section p {
            font-size: 13px;
            color: #475569;
            line-height: 1.6;
        }

        .accept-checkbox-row {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 14px 16px;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            margin-bottom: 20px;
            cursor: pointer;
        }

        .accept-checkbox-row input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 2px;
            accent-color: #1f5e3b;
            cursor: pointer;
            flex-shrink: 0;
        }

        .accept-checkbox-label {
            font-size: 13.5px;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.45;
            cursor: pointer;
        }

        .btn-accept {
            width: 100%;
            background: #1f5e3b;
            color: #ffffff;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-accept:hover {
            background: #16452b;
        }

        .footer-action {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
            font-size: 12px;
            color: #64748b;
            gap: 12px;
            flex-wrap: wrap;
        }

        .logout-link-btn {
            background: none;
            border: none;
            color: #dc2626;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .logout-link-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="terms-card">
        <div class="terms-header">
            <div class="terms-header-left">
                <div class="terms-badge-icon">
                    <i class="fa-solid fa-file-contract"></i>
                </div>
                <div>
                    <h1>Terms and Conditions</h1>
                    <p>Effective Date: {{ $effectiveDate }}</p>
                </div>
            </div>

            <span class="version-pill">
                <i class="fa-solid fa-tag"></i>
                Version {{ $currentVersion }}
            </span>
        </div>

        <div class="terms-body">
            @if(session('success'))
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check" style="margin-top: 2px;"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($isUpdatedVersion)
                <div class="alert-info">
                    <i class="fa-solid fa-circle-info" style="margin-top: 2px;"></i>
                    <span>
                        The SmartGate Terms and Conditions have been updated from Version {{ $user->terms_version }} to <strong>Version {{ $currentVersion }}</strong>. Please review and accept the updated terms before accessing the dashboard.
                    </span>
                </div>
            @elseif(session('info'))
                <div class="alert-info">
                    <i class="fa-solid fa-circle-info" style="margin-top: 2px;"></i>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    <i class="fa-solid fa-circle-exclamation" style="margin-top: 2px;"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <div class="terms-scroll-box">
                @include('terms._content')
            </div>

            <form action="{{ route('terms.accept.store') }}" method="POST">
                @csrf

                <label class="accept-checkbox-row" for="accept_terms">
                    <input type="checkbox" id="accept_terms" name="accept_terms" value="1" required>
                    <span class="accept-checkbox-label">
                        I have read, understood, and agree to abide by the SmartGate Terms and Conditions (Version {{ $currentVersion }}).
                    </span>
                </label>

                <button type="submit" class="btn-accept">
                    <i class="fa-solid fa-check"></i>
                    <span>Accept and Continue</span>
                </button>
            </form>

            <div class="footer-action">
                <span>Signed in as <strong>{{ $user->email }}</strong></span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-link-btn">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
