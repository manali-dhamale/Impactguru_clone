<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    
    <h2>Welcome Back</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        
        <div style="margin-bottom: 10px;">
            <label>Email:</label><br>
            <input type="email" name="email" required value="{{ old('email') }}">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>Password:</label><br>
            <input type="password" name="password" required>
        </div>
        
        <button type="submit">Log In</button>
    </form>

    <p style="margin-top: 20px;">
        Don't have an account? <a href="{{ route('register') }}">Sign Up here</a>.
    </p>

</body>
</html>