<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
    <link rel="stylesheet" href="{{ asset('css/categories.css') }}">
</head>
<body>

    <div class="container">
        <h1>Categories</h1>
        <a href="/categories/create" class="btn-primary">Add New Category</a>

        @if (session('success'))
            <div style="margin-bottom: 16px; color: #27ae60; padding: 10px; background-color: #d5f4e6;">
                {{ session('success') }}
            </div>
        @endif

        <table class="product-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="/categories/{{ $category->id }}/edit" class="btn-edit">Edit</a>

                                <form action="/categories/{{ $category->id }}" method="POST" onsubmit="return confirm('Delete this category?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">No categories found. <a href="/categories/create">Create one</a></td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            <a href="/products" class="btn-edit">Back to Products</a>
        </div>
    </div>

</body>
</html>