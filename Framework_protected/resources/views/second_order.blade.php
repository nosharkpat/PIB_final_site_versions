<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Second-Order SQLi Lab (Laravel Secured)</title>
</head>
<body>
<h2>Second-Order SQL Injection Module</h2>

<h3>1. Input Storage</h3>
<form method="POST" action="{{ route('second.store') }}">
    @csrf
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Note String:</label><br>
    <input type="text" name="note" required><br><br>

    <button type="submit">Save Entry</button>
</form>

<hr>

<h3>2. Trigger Secondary Query</h3>
<form method="GET" action="{{ route('second.order') }}">
    <label>Fetch stored note for user:</label><br>
    <input type="text" name="fetch_user" required><br><br>
    <button type="submit">Execute Secondary Query</button>
</form>

<div>
    @if(isset($stored))
        <p style="color:green;">Note stored safely in database table!</p>
    @endif
    @if(isset($processedData))
        <p>{{ $processedData }}</p>
    @endif
</div>
<br><a href="{{ route('hub') }}">Back to Hub</a>
</body>
</html>
