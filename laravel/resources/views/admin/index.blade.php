<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .header {
            background-color: #333;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h2 {
            margin: 0;
        }
        .logout a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border: 1px solid white;
            border-radius: 5px;
        }
        .container {
            padding: 20px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .card h3 {
            margin-top: 0;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Dashboard Admin</h2>
        <div class="logout">
            <a href="{{ route('admin.logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Logout
            </a>
            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </div>

    <div class="container">
        <h1>Welcome to the Admin Dashboard</h1>

        <div class="stats-grid">
            <div class="card">
                <h3>Total Users</h3>
                <p>{{ $totalUsers ?? 0 }}</p>
            </div>
            <div class="card">
                <h3>Active Sessions</h3>
                <p>{{ $activeSessions ?? 0 }}</p>
            </div>
            <div class="card">
                <h3>New Signups</h3>
                <p>{{ $newSignups ?? 0 }}</p>
            </div>
            <div class="card">
                <h3>Server Load</h3>
                <p>{{ $serverLoad ?? 0 }}%</p>
            </div>
        </div>
    </div>
</body>
</html>
