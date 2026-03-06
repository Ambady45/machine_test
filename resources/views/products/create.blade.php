@extends('layouts.app')

@section('content')
<h1>Create Product</h1>

<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Product Name">
    <input type="number" name="quantity" placeholder="Quantity">
    <select name="warehouse_id">
        @foreach($warehouses as $warehouse)
            <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
        @endforeach
    </select>
    <button type="submit">Save</button>
</form>
@endsection
