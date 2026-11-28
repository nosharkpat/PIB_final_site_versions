<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Lookup (Laravel Secured)</title>
</head>
<body>
<h2>Account Status Check</h2>
<form method="GET" action="{{ route('status.check') }}">
    <label>Enter Username to Check:</label>
    <input type="text" name="username" required>
    <button type="submit">Check Status</button>
</form>

<div>
    @if($exists === true)
        <p style="color:green;">Status: Account exists in system.</p>
    @elseif($exists === false)
        <p style="color:red;">Status: Account does not exist.</p>
    @endif
</div>
<br><a href="{{ route('hub') }}">Back to Hub</a>
</body>
</html>
