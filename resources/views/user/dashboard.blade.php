<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
</head>
<body>

<div class="container" style="margin-top:20px;">

    <!-- LOGOUT BUTTON -->
    <form method="POST" action="{{ route('user.logout') }}" style="float:right;">
        @csrf
        <button type="submit" style="background:red;color:white;padding:6px 12px;border:none;">
            Logout
        </button>
    </form>

    <h2>Welcome, {{ Auth::user()->name ?? 'User' }}</h2>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <h3>Upcoming Events</h3>

    @forelse($events as $event)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <h4>{{ $event->title }}</h4>
            <p>{{ $event->description }}</p>
            <p>Date: {{ $event->event_date }}</p>

            <form method="POST" action="{{ route('user.book', $event->id) }}">
                @csrf
                <button type="submit">Book Event</button>
            </form>
        </div>
    @empty
        <p>No events available.</p>
    @endforelse

</div>

</body>
</html>
