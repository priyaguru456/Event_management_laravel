<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container" style="max-width: 400px; margin-top:50px;">
        <h2>Admin Login</h2>

        @if(session('error'))
            <div style="color:red">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div>
                <label>Email:</label>
                <input type="email" name="email" required class="form-control">
            </div>
            <div>
                <label>Password:</label>
                <input type="password" name="password" required class="form-control">
            </div>
            <br>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>
</body>
</html>
