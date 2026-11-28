<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Search (Laravel Secured)</title>
</head>
<body>
<h2>Product Search Module</h2>
<form method="GET" action="{{ route('search') }}">
    <label>Search Product Name:</label>
    <input type="text" name="query">
    <button type="submit">Search</button>
</form>

<div>
    @if($searched)
        @forelse($products as $product)
            <p><strong>Item:</strong> {{ $product->name }} | <strong>Price:</strong> ${{ $product->price }}<br>
                <strong>Description:</strong> {{ $product->description }}</p><hr>
        @empty
            <p>No products found matching that criteria.</p>
        @endforelse
    @endif
</div>
<br><a href="{{ route('hub') }}">Back to Hub</a>
</body>
</html>
