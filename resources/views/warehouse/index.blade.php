@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

<h4>Warehouses</h4>

<a href="{{ route('warehouse.create') }}" class="btn btn-primary">
Add Warehouse
</a>

</div>


<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Name</th>
<th>Location</th>
<th>Action</th>
</tr>

@foreach($warehouses as $warehouse)

<tr>

<td>{{ $warehouse->id }}</td>
<td>{{ $warehouse->name }}</td>
<td>{{ $warehouse->location }}</td>

<td>

<a href="{{ route('warehouse.edit',$warehouse->id) }}" class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('warehouse.destroy',$warehouse->id) }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">Delete</button>
<td>
<a href="{{ route('products.index', $warehouse->id) }}" class="btn btn-primary btn-md">
 
 add and view Products
</a>
</td>

</form>

</td>

</tr>

@endforeach

</table>

@endsection