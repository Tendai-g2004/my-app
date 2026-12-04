
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sign In') - SmartGate</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #eef1f0;
            --surface: #fafbfa;
            --line: #dde3e1;
            --ink: #26302f;
            --muted: #6f7c7a;
            --accent: #4f6f6a;
            --accent-soft: #e1ebe8;
            --danger: #a74747;
            --danger-bg: #f4e3e1;
            --success: #47765d;
            --success-bg: #e2eee7;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Figtree", sans-serif;
            background: var(--bg);
            color: var(--ink);
            min-height: 100vh;
        }

        .auth-split {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
            width: 100%;
        }

        /* LOGIN FORM */

        .auth-left {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 9%;
            background: var(--surface);
            min-height: 100vh;
        }

        .auth-form-container {
            width: 100%;
            max-width: 440px;
        }

        .form-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 42px;
        }

        .form-brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--accent-soft);
            color: var(--accent);
            border-radius: 12px;
            font-size: 19px;
        }

        .form-brand strong {
            font-size: 21px;
            font-weight: 700;
        }

        .form-heading {
            font-size: 34px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-subtitle {
            color: var(--muted);
            font-size: 15px;
            margin-bottom: 35px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #84918e;
        }

        .form-input {
            width: 100%;
            height: 51px;
            padding: 0 45px;
            border: 1px solid var(--line);
            border-radius: 9px;
            background: #fff;
            color: var(--ink);
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        .form-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,111,106,.12);
        }

        .form-input.is-error {
            border-color: var(--danger);
        }

        .toggle-btn {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            padding: 5px;
        }

        .form-row {
            display: flex;
            justify-content: flex-end;
            margin: 4px 0 27px;
        }

        .link {
            color: var(--accent);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .link:hover {
            text-decoration: underline;
        }

        .btn {
            width: 100%;
            height: 51px;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
        }

        .btn-primary:hover {
            background: #3e5b56;
        }

        .btn:disabled {
            opacity: .7;
            cursor: not-allowed;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .alert-error {
            color: var(--danger);
            background: var(--danger-bg);
        }

        .alert-success {
            color: var(--success);
            background: var(--success-bg);
        }

        .field-error {
            color: var(--danger);
            font-size: 12px;
            margin-top: 6px;
        }

        .spinner {
            display: none;
            width: 17px;
            height: 17px;
            border: 2px solid rgba(255,255,255,.4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
            margin-left: 9px;
            vertical-align: middle;
        }

        .loading .spinner {
            display: inline-block;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* RIGHT SIDE - PHOTOGRAPH */

        .auth-right {
            min-height: 100vh;
            background: #dce5e1;
            overflow: hidden;
        }

        .auth-photo {
            width: 100%;
            height: 100%;
            min-height: 100vh;
            background-image: url('/images/smartgate-login.jpg');
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        @media (max-width: 850px) {
            .auth-split {
                grid-template-columns: 1fr;
            }

            .auth-left {
                min-height: 100vh;
                padding: 45px 25px;
            }

            .auth-right {
                min-height: 350px;
            }

            .auth-photo {
                min-height: 350px;
            }
        }

        @media (max-width: 480px) {
            .form-heading {
                font-size: 29px;
            }

            .form-brand {
                margin-bottom: 32px;
            }
        }
    </style>

    @stack('head')
</head>

<body>

    <div class="auth-split">

        <section class="auth-left">
            <div class="auth-form-container">
                @yield('form')
            </div>
        </section>

        <section class="auth-right">
            <div class="auth-photo"></div>
        </section>

    </div>

    @stack('scripts')

</body>
</html>
