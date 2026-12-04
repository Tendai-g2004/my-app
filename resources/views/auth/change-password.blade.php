<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password - SmartGate Security</title>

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
            position: relative;
            overflow: hidden;
        }

        /* Glowing background accents */
        body::before {
            content: '';
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.18) 0%, rgba(0, 0, 0, 0) 70%);
            top: -120px;
            right: -100px;
        }

        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.2) 0%, rgba(0, 0, 0, 0) 70%);
            bottom: -100px;
            left: -80px;
        }

        .auth-card {
            width: 100%;
            max-width: 480px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.1);
            overflow: hidden;
            position: relative;
            z-index: 10;
        }

        .auth-header {
            background-color: #0f172a;
            padding: 30px 28px 24px;
            text-align: center;
            color: #ffffff;
            border-bottom: 1px solid #1e293b;
        }

        .auth-logo-badge {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 26px;
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.35);
        }

        .auth-header h1 {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .auth-header p {
            font-size: 13px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .auth-body {
            padding: 30px 28px;
        }

        .security-notice {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 22px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 13px;
            color: #92400e;
            line-height: 1.5;
        }

        .security-notice i {
            font-size: 18px;
            color: #d97706;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i.field-icon {
            position: absolute;
            left: 14px;
            color: #94a3b8;
            font-size: 15px;
            pointer-events: none;
        }

        .input-wrapper input {
            width: 100%;
            padding: 12px 44px 12px 42px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            color: #0f172a;
            outline: none;
            transition: all 0.2s ease;
            background-color: #f8fafc;
        }

        .input-wrapper input:focus {
            border-color: #2563eb;
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        /* Show/Hide Toggle Button */
        .toggle-password-btn {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 6px;
            font-size: 15px;
            transition: color 0.2s ease;
        }

        .toggle-password-btn:hover {
            color: #2563eb;
        }

        /* Password Rules Checklist */
        .rule-checklist {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 22px;
            font-size: 12px;
            color: #64748b;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .rule-item {
            display: flex;
            align-items: center;
            gap: 8px;
            transition: color 0.2s ease;
        }

        .rule-item i {
            font-size: 12px;
        }

        .rule-item.valid {
            color: #10b981;
            font-weight: 600;
        }

        .rule-item.invalid {
            color: #64748b;
        }

        .btn-submit {
            width: 100%;
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 13px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .btn-submit:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-warning {
            background-color: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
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
        }

        .logout-link-btn {
            background: none;
            border: none;
            color: #ef4444;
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

        .auth-footer {
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            padding: 14px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <div class="auth-card">
        <!-- Header -->
        <div class="auth-header">
            <div class="auth-logo-badge">
                <i class="fa-solid fa-key"></i>
            </div>
            <h1>First-Login Security Requirement</h1>
            <p>Set a Secure Personal Administrator Password</p>
        </div>

        <!-- Body -->
        <div class="auth-body">
            <!-- Advisory Notice -->
            <div class="security-notice">
                <i class="fa-solid fa-shield-halved"></i>
                <div>
                    <strong>Action Required:</strong> To protect the SmartGate Vehicle Access Control infrastructure, all newly provisioned administrator accounts must replace their initial password before accessing operations.
                </div>
            </div>

            @if(session('warning'))
                <div class="alert-warning">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>
                        <ul style="padding-left: 16px; margin: 0; font-size: 13px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('password.change.update') }}" method="POST">
                @csrf

                <!-- New Password -->
                <div class="form-group">
                    <label for="password">New Password <span style="color:#ef4444;">*</span></label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock field-icon"></i>
                        <input type="password" id="password" name="password" required autofocus placeholder="Enter new password (min. 8 characters)" autocomplete="new-password">
                        <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility('password', this)" title="Show/Hide password" aria-label="Toggle password view">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Confirm New Password -->
                <div class="form-group">
                    <label for="password_confirmation">Confirm New Password <span style="color:#ef4444;">*</span></label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-shield-check field-icon"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Re-enter new password to confirm" autocomplete="new-password">
                        <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility('password_confirmation', this)" title="Show/Hide confirmation" aria-label="Toggle confirm view">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Dynamic Requirement Checklist -->
                <div class="rule-checklist">
                    <div class="rule-item invalid" id="ruleLength">
                        <i class="fa-solid fa-circle-xmark"></i>
                        <span>Minimum 8 characters in length</span>
                    </div>
                    <div class="rule-item invalid" id="ruleMatch">
                        <i class="fa-solid fa-circle-xmark"></i>
                        <span>Passwords match each other</span>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fa-solid fa-check"></i>
                    <span>Set New Password & Open Dashboard</span>
                </button>
            </form>

            <div class="footer-action">
                <span>Signed in as <strong>{{ auth()->user()->email ?? 'admin@smartgate.test' }}</strong></span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-link-btn">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Sign Out
                    </button>
                </form>
            </div>
        </div>

        <!-- Footer -->
        <div class="auth-footer">
            SmartGate AI Engine • Access Control Security Standard
        </div>
    </div>

    <script>
        // Toggle Show / Hide Password
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Real-time password validation indicators
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        const ruleLength = document.getElementById('ruleLength');
        const ruleMatch = document.getElementById('ruleMatch');

        function validatePassword() {
            const val = passwordInput.value;
            const confirmVal = confirmInput.value;

            // Length check
            if (val.length >= 8) {
                ruleLength.classList.remove('invalid');
                ruleLength.classList.add('valid');
                ruleLength.querySelector('i').className = 'fa-solid fa-circle-check';
            } else {
                ruleLength.classList.remove('valid');
                ruleLength.classList.add('invalid');
                ruleLength.querySelector('i').className = 'fa-solid fa-circle-xmark';
            }

            // Match check
            if (val.length > 0 && val === confirmVal) {
                ruleMatch.classList.remove('invalid');
                ruleMatch.classList.add('valid');
                ruleMatch.querySelector('i').className = 'fa-solid fa-circle-check';
            } else {
                ruleMatch.classList.remove('valid');
                ruleMatch.classList.add('invalid');
                ruleMatch.querySelector('i').className = 'fa-solid fa-circle-xmark';
            }
        }

        passwordInput.addEventListener('input', validatePassword);
        confirmInput.addEventListener('input', validatePassword);
    </script>
</body>
</html>
