<!DOCTYPE html>
<html>
<head>
    <title>SmartGate Dashboard</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Segoe UI, sans-serif;
        }

        body{
            background:#f4f7fc;
        }

        .sidebar{
            position:fixed;
            left:0;
            top:0;
            width:250px;
            height:100vh;
            background:#0f172a;
            color:white;
            padding-top:20px;
        }

        .logo{
            text-align:center;
            font-size:24px;
            font-weight:bold;
            margin-bottom:40px;
        }

        .menu a{
            display:block;
            padding:15px 25px;
            color:white;
            text-decoration:none;
            transition:0.3s;
        }

        .menu a:hover{
            background:#1e293b;
        }

        .main{
            margin-left:250px;
            padding:30px;
        }

        .header{
            margin-bottom:30px;
        }

        .header h1{
            color:#1e293b;
        }

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-top:20px;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:15px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .card h3{
            color:#64748b;
            margin-bottom:10px;
        }

        .card .number{
            font-size:36px;
            font-weight:bold;
        }

        .vehicles{
            border-left:6px solid #2563eb;
        }

        .gates{
            border-left:6px solid #10b981;
        }

        .logs{
            border-left:6px solid #f59e0b;
        }

        .denied{
            border-left:6px solid #ef4444;
        }

        .status-table{
            margin-top:40px;
            background:white;
            border-radius:15px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            padding:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th,
        table td{
            padding:15px;
            text-align:left;
            border-bottom:1px solid #ddd;
        }

        .online{
            color:green;
            font-weight:bold;
        }

        .offline{
            color:red;
            font-weight:bold;
        }
    </style>

</head>
<body>

<div class="sidebar">

    <div class="logo">
        🚗 SmartGate
    </div>

    <div class="menu">
        <a href="#">Dashboard</a>
        <a href="#">Vehicles</a>
        <a href="#">Gates</a>
        <a href="#">Access Logs</a>
        <a href="#">Users</a>
        <a href="#">Reports</a>
    </div>

</div>

<div class="main">

    <div class="header">
        <h1>SmartGate Security Control Centre</h1>
        <p>Welcome Tendai</p>
    </div>

    <div class="cards">

        <div class="card vehicles">
            <h3>Total Vehicles</h3>
            <div class="number">125</div>
        </div>

        <div class="card gates">
            <h3>Active Gates</h3>
            <div class="number">4</div>
        </div>

        <div class="card logs">
            <h3>Access Logs Today</h3>
            <div class="number">312</div>
        </div>

        <div class="card denied">
            <h3>Denied Access</h3>
            <div class="number">8</div>
        </div>

    </div>

    <div class="status-table">

        <h2>Gate Status</h2>

        <table>

            <tr>
                <th>Gate</th>
                <th>Location</th>
                <th>Status</th>
            </tr>

            <tr>
                <td>Gate A</td>
                <td>Main Entrance</td>
                <td class="online">🟢 Online</td>
            </tr>

            <tr>
                <td>Gate B</td>
                <td>Loading Bay</td>
                <td class="online">🟢 Online</td>
            </tr>

            <tr>
                <td>Gate C</td>
                <td>Warehouse</td>
                <td class="offline">🔴 Offline</td>
            </tr>

        </table>

    </div>

</div>

</body>
</html>