<!DOCTYPE html>
<html>
<head>
    <title>Warehouse Management</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav>
        <a href="{{ route('warehouses.index') }}">Warehouses</a> |
        <a href="{{ route('products.index') }}">Products</a> |
    </nav>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>