<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ImpactGuru Admin</title>
    <style>
        /* Base Styling */
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; height: 100vh; background-color: #f4f6f9; color: #333; }
        
        /* Sidebar Styling */
        .sidebar { width: 250px; background: #2c3e50; color: white; display: flex; flex-direction: column; }
        .sidebar h2 { text-align: center; padding: 20px 0; margin: 0; background: #1a252f; font-size: 1.5rem; letter-spacing: 1px; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 25px; display: block; border-left: 4px solid transparent; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; border-left: 4px solid #0da2e3; color: white; }
        
        /* Content Area */
        .content { flex-grow: 1; padding: 30px; overflow-y: auto; }
        
        /* Reusable Card & Table UI */
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 15px; border-bottom: 1px solid #e9ecef; text-align: left; }
        th { background-color: #f8f9fa; color: #495057; font-weight: 600; }
        tr:hover { background-color: #f1f3f5; }
        
        /* Buttons */
        .btn-primary { background: #0da2e3; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px; display: inline-block; }
        .btn-primary:hover { background: #0b8ec6; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Admin Panel</h2>
        
        <a href="{{ route('admin.dashboard') }}" class="active">DashboardOverview</a>
        <a href="{{ route('admin.users') }}">Users Management</a>
        <a href="{{ route('admin.campaigns') }}">All Campaigns</a>
        <a href="{{ route('admin.donations') }}">All Donations</a>
        
        <a href="{{ url('/') }}" style="margin-top: auto; border-top: 1px solid #1a252f;">← Back to Main Site</a>
    </div>

    <div class="content">
        @yield('content')  //dynamically replaced by unique content inside view
    </div>

</body>
</html>