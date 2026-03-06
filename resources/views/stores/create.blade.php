<form action="{{ route('stores.store') }}" method="POST">
@csrf

<input type="text" name="name" placeholder="Store Name" required>

<input type="text" name="location" placeholder="Store Location" required>

<select name="warehouse_id">
@foreach($warehouses as $warehouse)
<option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
@endforeach
</select>

<button type="submit">Save</button>

</form>