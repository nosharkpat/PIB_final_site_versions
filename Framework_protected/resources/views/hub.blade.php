<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SQLi Test Lab Hub (Laravel Secured)</title>
</head>
<body>
<h2>1. Authentication Module (Laravel Query Builder)</h2>

<form method="POST" action="{{ route('login') }}">
    @csrf
    <label>Username:</label><br>
    <input type="text" name="user_input" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="pass_input" required><br><br>

    <button type="submit">Log In</button>
</form>

<div>
    @if(isset($loginStatus) && $loginStatus === 'success')
    <p style="color: green;">Hello <strong>{{ $username }}</strong>, your color preference is <strong>{{ $color }}</strong>.</p>
    @elseif(isset($loginStatus) && $loginStatus === 'failed')
    <p style="color: red;">Failed! Invalid username or password.</p>
    @endif
</div>

<hr>
<h3>Secured Application Modules</h3>
<ul>
    <li><a href="{{ route('search') }}">Product Search (Parameterized LIKE)</a></li>
    <li><a href="{{ route('users.list') }}">User Directory (Allow-Listed ORDER BY)</a></li>
    <li><a href="{{ route('status.check') }}">Account Lookup (Parameterized Lookup)</a></li>
    <li><a href="{{ route('profile.form') }}">Profile Manager (Parameterized UPDATE)</a></li>
    <li><a href="{{ route('second.order') }}">Note Storage (Two-Stage Parameterization)</a></li>
</ul>
<p>Peak Memory: {{ round(memory_get_peak_usage(true) / 1048576, 2) }} MB</p>
</body>
</html>
