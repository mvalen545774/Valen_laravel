<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Category</title>
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body>

    <div class="container">
        <h1>Create New Category</h1>

        @if ($errors->any())
            <div style="margin-bottom: 16px; color: #c0392b;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/categories" method="POST" class="product-form">
            @csrf

            <div class="form-group">
                <label for="name">Category Name:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            </div>


            <button type="submit" class="btn-submit">Create Category</button>
        </form>

        <div style="margin-top: 20px;">
            <a href="/categories" class="btn-edit">Back to Categories</a>
        </div>
    </div>

</body>
</html>