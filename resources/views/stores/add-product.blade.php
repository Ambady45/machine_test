@extends('layouts.app')

@section('content')

<div class="container">

<h3>Add Product to Store: {{ $store->name }}</h3>

<form action="{{ route('stores.saveProduct',$store->id) }}" method="POST">
@csrf

<div class="mb-3">
<label>Product</label>

<select name="product_id" class="form-control" required>
<option value="">Select Product</option>

@foreach($products as $product)
<option value="{{ $product->id }}">
{{ $product->name }} (Available: {{ $product->quantity }})
</option>
@endforeach

</select>
</div>

<div class="mb-3">
<label>Quantity</label>
<input type="number" name="quantity" class="form-control" required>
</div>

<button type="submit" class="btn btn-primary">
Save Product
</button>

<a href="{{ route('store.index') }}" class="btn btn-secondary">
Back
</a>

</form>

</div>

@endsection