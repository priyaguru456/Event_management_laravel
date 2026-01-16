<!DOCTYPE html>
<html>
<head>
    <title>User Register</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div style="max-width:400px; margin:50px auto;">
        <h2>Register</h2>

        @if($errors->any())
            <div style="color:red">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('user.register.submit') }}">
            @csrf
            <div>
                <label>Name:</label>
                <input type="text" name="name" required class="form-control">
            </div>
            <div>
                <label>Email:</label>
                <input type="email" name="email" required class="form-control">
            </div>
            <div>
                <label>Password:</label>
                <input type="password" name="password" required class="form-control">
            </div>
            <div>
                <label>Confirm Password:</label>
                <input type="password" name="password_confirmation" required class="form-control">
            </div>
            <br>
            <button type="submit" class="btn btn-success">Register</button>
            <a href="{{ route('user.login') }}">Back to Login</a>
        </form>
    </div>
</body>
</html>
