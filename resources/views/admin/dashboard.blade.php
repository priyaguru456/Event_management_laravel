<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; }
        .btn-success { background-color: #28a745; color: white; }
        .btn-warning { background-color: #ffc107; color: black; }
        .btn-danger { background-color: #dc3545; color: white; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: left; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 3px; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-error { background-color: #f8d7da; color: #721c24; }
        .logout { float: right; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Welcome, {{ auth()->guard('admin')->user()->name }}!</h2>

        <!-- Logout button -->
        <form method="POST" action="{{ route('admin.logout') }}" class="logout">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
        <div style="clear: both;"></div>

        <a href="{{ route('admin.events.create') }}" class="btn btn-success">Create New Event</a>
        <hr>

        <!-- Success message -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Error message -->
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <h3>All Events</h3>
        <table>
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Tickets Available</th>
                <th>Actions</th>
            </tr>
            @forelse($events as $event)
                <tr>
                    <td>{{ $event->title }}</td>
                    <td>{{ $event->event_date }}</td>
                    <td>{{ $event->tickets_available }}</td>
                    <td>
                        <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('admin.events.delete', $event->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" onclick="return confirm('Delete this event?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">No events found.</td>
                </tr>
            @endforelse
        </table>
    </div>
</body>
</html>
