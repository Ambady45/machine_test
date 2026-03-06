@extends('layouts.app')

@section('content')

<h1>Products</h1>

<a href="{{ route('products.create') }}">Create Product</a>

<table class="table table-bordered mt-3">

<tr>
<th>ID</th>
<th>Product Name</th>
<th>Quantity</th>
<th>Price</th>
<th>Warehouse</th>
</tr>

@foreach($products as $product)

<tr>

<td>{{ $product->id }}</td>
<td>{{ $product->name }}</td>
<td>{{ $product->quantity }}</td>
<td>{{ $product->price }}</td>
<td>{{ $product->warehouse->name }}</td>
<td>
<a href="{{ route('products.edit',$product->id) }}" class="btn btn-warning">
Edit
</a>

<!-- DELETE BUTTON -->
<form action="{{ route('products.destroy',$product->id) }}" method="POST" style="display:inline">

@csrf
@method('DELETE')

<button type="submit" class="btn btn-danger"
onclick="return confirm('Are you sure?')">
Delete
</button>

</form>

</td>
</tr>

@endforeach

</table>
<div class="d-flex justify-center w-100">
    <a href="{{ route('warehouses.index') }}" class="btn btn-secondary mb-3">
    Back
</a>
</div>

@endsection