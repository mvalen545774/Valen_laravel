<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Product</title>
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body>

    <div class="container">
        <h1>Create New Product</h1>

        @if ($errors->any())
            <div style="margin-bottom: 16px; color: #c0392b;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/products123" method="POST" class="product-form">
            @csrf

            <div class="form-group">
                <label for="name123">Name:</label>
                <input type="text" id="name123" name="name123" value="{{ old('name123') }}">
            </div>

            <div class="form-group">
                <label for="price123">Price:</label>
                <input type="text" id="price123" name="price123" value="{{ old('price123') }}">
            </div>

            <div class="form-group">
                <label for="category_id">Category:</label>
                <select id="category_id" name="category_id">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-submit">Create Product</button>
        </form>

        <div style="margin-top: 20px;">
            <a href="/products" class="btn-edit">Back to Products</a>
        </div>
    </div>

</body>
</html>