<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Directory (Laravel Secured)</title>
</head>
<body>
<h2>User Directory Module</h2>
<p>Sort options:
    <a href="{{ route('users.list', ['sort' => 'id']) }}">Sort by ID</a> |
    <a href="{{ route('users.list', ['sort' => 'username']) }}">Sort by Username</a> |
    <a href="{{ route('users.list', ['sort' => 'color_preference']) }}">Sort by Color</a>
</p>

@if($users->isNotEmpty())
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Color Preference</th>
        </tr>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->color_preference }}</td>
            </tr>
        @endforeach
    </table>
@endif
<br><a href="{{ route('hub') }}">Back to Hub</a>
</body>
</html>
