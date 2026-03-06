<h2>{{ $store->name }}</h2>

<table border="1">
<tr>
<th>Product</th>
<th>Quantity</th>
</tr>

@foreach($products as $item)

<tr>
<td>{{ $item->product->name }}</td>
<td>{{ $item->quantity }}</td>
</tr>

@endforeach

</table>