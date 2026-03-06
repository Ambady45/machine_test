<!DOCTYPE html>
<html>
<head>
    <title>Create Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Create Product</h2>

    <a href="{{ route('products.index') }}" class="btn btn-secondary mb-3">
        Back
    </a>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('products.store') }}" method="POST">

                @csrf

                <!-- Product Name -->
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter product name" required>
                </div>

                <!-- Quantity -->
                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" class="form-control" placeholder="Enter quantity" required>
                </div>

                <!-- Price -->
                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" class="form-control" placeholder="Enter price" required>
                </div>

                <!-- Warehouse -->
                <div class="mb-3">
                    <label class="form-label">Warehouse</label>

                    <select name="warehouse_id" class="form-control" required>

                    <option value="">Select Warehouse</option>

                    @foreach($warehouses as $warehouse)

                    <option value="{{ $warehouse->id }}">
                    {{ $warehouse->name }}
                    </option>

                    @endforeach

                    </select>

</div>

                <!-- Submit -->
                <button type="submit" class="btn btn-success">
                    Save Product
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>