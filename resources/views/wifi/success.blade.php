<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connected to Wi-Fi</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f3f4f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); width: 100%; max-width: 360px; text-align: center; }
        .icon { font-size: 48px; margin-bottom: 10px; }
        h2 { color: #059669; margin-top: 0; }
        p { color: #4b5563; }
        .status-badge { background: #d1fae5; color: #065f46; padding: 6px 12px; border-radius: 20px; font-weight: bold; font-size: 14px; display: inline-block; margin-top: 10px; }
    </style>
</head>
<body>

    <div class="card">
        <div class="icon">✅</div>
        <h2>You are Connected!</h2>
        
        <p>Welcome, <strong>{{ session('guestName', 'Guest') }}</strong>!</p>
        <p>You now have full access to the internet.</p>

        <div class="status-badge">Status: Online</div>
    </div>

</body>
</html>