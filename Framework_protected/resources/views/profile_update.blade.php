<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile (Laravel Secured)</title>
</head>
<body>
<h2>Update Account Settings</h2>
<form method="POST" action="{{ route('profile.update') }}">
    @csrf
    <label>Target Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>New Color Preference:</label><br>
    <input type="text" name="color" required><br><br>

    <button type="submit">Update Record</button>
</form>

<div>
    @if(isset($submitted))
        @if($updated)
            <p style="color:green;">Record updated successfully.</p>
        @else
            <p style="color:orange;">No changes made (user not found or value unchanged).</p>
        @endif
    @endif
</div>
<br><a href="{{ route('hub') }}">Back to Hub</a>
</body>
</html>
