@extends('layouts.app')

@section('content')

<h4>Add Warehouse</h4>

<form method="POST" action="{{ route('warehouse.store') }}">

@csrf

<div class="mb-3">

<label>Name</label>

<input type="text" name="name" class="form-control" required>

</div>

<div class="mb-3">

<label>Location</label>

<input type="text" name="location" class="form-control" required>

</div>

<button class="btn btn-success">Save Warehouse</button>

<a href="/warehouse" class="btn btn-secondary">Back</a>

</form>

@endsection