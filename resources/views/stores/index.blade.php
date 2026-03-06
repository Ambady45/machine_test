<!DOCTYPE html>
<html>
<head>
    <title>Store Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            text-align: center;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        a.btn {
            text-decoration: none;
            padding: 8px 15px;
            margin: 5px;
            border-radius: 5px;
            color: #fff;
            background-color: #007bff;
            transition: 0.3s;
        }

        a.btn-success {
            background-color: #28a745;
        }

        a.btn:hover {
            opacity: 0.8;
        }

        table {
            width: 90%;
            margin: 0 auto 30px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        ul li {
            margin: 3px 0;
        }

        button {
            padding: 6px 12px;
            background: #dc3545;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>

    <h2>Store Management</h2>

    <a href="{{ route('store.create') }}" class="btn">Add Store</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Warehouse</th>
            <th>Products</th>
            <th>Action</th>
            <th>Add Product</th>
        </tr>

        @foreach($stores as $store)
        <tr>
            <td>{{ $store->id }}</td>
            <td>{{ $store->name }}</td>
            <td>{{ $store->warehouse_id }}</td>
            <td>
                <ul>
                    @foreach($store->storeProducts as $sp)
                        <li>{{ $sp->product->name }} - Qty: {{ $sp->quantity }}</li>
                    @endforeach
                </ul>
            </td>
            <td>
                <a href="{{ route('store.edit',$store->id) }}" class="btn">Edit</a>
                <form action="{{ route('store.destroy',$store->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button>Delete</button>
                </form>
            </td>
            <td>
                <a href="{{ route('stores.addProductForm',$store->id) }}" class="btn btn-success">
                    Add Product
                </a>
            </td>
        </tr>
        @endforeach
    </table>

</body>
</html>