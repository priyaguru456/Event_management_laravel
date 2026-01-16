<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container" style="margin-top:20px;">
        <h2>Edit Event</h2>

        @if($errors->any())
            <div style="color:red">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.events.update', $event->id) }}">
            @csrf
            @method('PUT')

            <div>
                <label>Title:</label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" class="form-control" required>
            </div>

            <div>
                <label>Description:</label>
                <textarea name="description" class="form-control" required>{{ old('description', $event->description) }}</textarea>
            </div>

            <div>
                <label>Event Date:</label>
                <input type="datetime-local" name="event_date" value="{{ old('event_date', date('Y-m-d\TH:i', strtotime($event->event_date))) }}" class="form-control" required>
            </div>

            <div>
                <label>Tickets Available:</label>
                <input type="number" name="tickets_available" value="{{ old('tickets_available', $event->tickets_available) }}" class="form-control" required min="1">
            </div>

            <br>
            <button type="submit" class="btn btn-success">Update Event</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
</body>
</html>
