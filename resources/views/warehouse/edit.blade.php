@extends('layouts.app')

@section('content')

<div class="container">

<h3>Edit Warehouse</h3>

<form action="{{ route('warehouses.update', $warehouse->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label class="form-label">Warehouse Name</label>

<input type="text" name="name" class="form-control"
value="{{ $warehouse->name }}" required>

</div>

<div class="mb-3">

<label class="form-label">Location</label>

<input type="text" name="location" class="form-control"
value="{{ $warehouse->location }}" required>

</div>

<button type="submit" class="btn btn-success">
Update Warehouse
</button>

<a href="{{ route('warehouses.index') }}" class="btn btn-secondary">
Back
</a>

</form>

</div>

@endsection