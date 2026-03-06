@extends('layouts.app')

@section('content')
<h1>Warehouses</h1>

<a href="{{ route('warehouses.create') }}">Create Warehouse</a>

<ul>
    @foreach($warehouses as $warehouse)
        <li>
            {{ $warehouse->name }}
            <a href="{{ route('warehouses.edit', $warehouse) }}">Edit</a>
            <form action="{{ route('warehouses.destroy', $warehouse) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </li>
    @endforeach
</ul>
@endsection
