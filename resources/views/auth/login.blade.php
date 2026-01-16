<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div style="max-width:400px; margin:50px auto;">
        <h2>User Login</h2>

        @if(session('error'))
            <div style="color:red">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('user.login.submit') }}">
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
        <p>Don't have an account? <a href="{{ route('user.register') }}">Register</a></p>
    </div>
</body>
</html>
