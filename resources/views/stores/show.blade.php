@extends('layouts.app')

@section('content')
<h1>{{ $store->name }}</h1>

<h3>Products in Store</h3>
<ul>
    @foreach($store->products as $product)
        <li>{{ $product->name }} (Qty: {{ $product->pivot->quantity }})</li>
    @endforeach
</ul>

<h3>Add Product</h3>
<form action="{{ url('stores/'.$store->id.'/products/'.$products->first()->id) }}" method="POST">
    @csrf
    <select name="product_id">
        @foreach($products as $product)
            <option value="{{ $product->id }}">{{ $product->name }} (Stock: {{ $product->quantity }})</option>
        @endforeach
    </select>
    <input type="number" name="quantity" placeholder="Quantity">
    <button type="submit">Add</button>
</form>
@endsection
