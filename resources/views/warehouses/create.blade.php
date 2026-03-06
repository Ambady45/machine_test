@extends('layouts.app')

@section('content')
<h1>Create Warehouse</h1>

<form action="{{ route('warehouses.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Warehouse Name">
    <button type="submit">Save</button>
</form>
@endsection
