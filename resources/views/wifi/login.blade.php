<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tendai Wi-Fi Portal</title>
    <!-- Google Font & FontAwesome Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Decorative Background Elements */
        body::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37,99,235,0.25) 0%, rgba(0,0,0,0) 70%);
            top: -50px;
            left: -50px;
        }

        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(14,165,233,0.2) 0%, rgba(0,0,0,0) 70%);
            bottom: -100px;
            right: -100px;
        }

        .portal-card {
            width: 100%;
            max-width: 400px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.3), 0 8px 10px -6px rgba(0,0,0,0.2);
            overflow: hidden;
            position: relative;
            z-index: 10;
        }

        /* Dark Header Banner */
        .portal-header {
            background: #1e293b;
            padding: 28px 20px;
            text-align: center;
            color: #ffffff;
        }

        .wifi-icon-wrapper {
            width: 60px;
            height: 60px;
            background: rgba(37, 99, 235, 0.2);
            border: 2px solid rgba(59, 130, 246, 0.4);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            color: #3b82f6;
            font-size: 24px;
        }

        .portal-header h1 {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        /* Form Container */
        .portal-body {
            padding: 30px 28px;
        }

        .portal-body h2 {
            font-size: 18px;
            color: #0f172a;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Input Styling with Icons */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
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
            transition: color 0.2s ease;
        }

        .input-wrapper input {
            width: 100%;
            padding: 12px 14px 12px 42px;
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

        .input-wrapper input:focus + i.field-icon {
            color: #2563eb;
        }

        /* Alert Box */
        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Action Button */
        .btn-submit {
            width: 100%;
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 24px;
        }

        .btn-submit:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        /* Terms & Footer */
        .terms-links {
            margin-top: 18px;
            text-align: center;
            font-size: 12px;
        }

        .terms-links a {
            color: #64748b;
            text-decoration: none;
            margin: 0 8px;
        }

        .terms-links a:hover {
            color: #2563eb;
            text-decoration: underline;
        }

        .portal-footer {
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            padding: 14px;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <div class="portal-card">
        <!-- Header -->
        <div class="portal-header">
            <div class="wifi-icon-wrapper">
                <i class="fa-solid fa-wifi"></i>
            </div>
            <h1>Tendai Wi-Fi Portal</h1>
        </div>

        <!-- Body / Form -->
        <div class="portal-body">
            <h2>Connect to Tendai Wi-Fi</h2>

            {{-- Display rejection banner --}}
            @if (session('error'))
                <div class="alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form action="{{ route('wifi.authenticate') }}" method="POST">
                @csrf

                <!-- Username Field -->
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <input type="text" id="username" name="username" required placeholder="Enter Username">
                        <i class="fa-regular fa-user field-icon"></i>
                    </div>
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" required placeholder="Enter Password">
                        <i class="fa-solid fa-lock field-icon"></i>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit">
                    <span>Connect to Internet</span>
                    <i class="fa-solid fa-chevron-right" style="font-size: 12px;"></i>
                </button>
            </form>

            <div class="terms-links">
                <a href="#">Terms of Service</a> • <a href="#">Acceptable Use Policy</a>
            </div>
        </div>

        <!-- Footer -->
        <div class="portal-footer">
            Powering Your Connectivity • Built with Care by Tendai Solutions
        </div>
    </div>

</body>
</html>