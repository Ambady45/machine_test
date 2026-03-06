<h2>Edit Product</h2>

<form action="{{ route('products.update',$product->id) }}" method="POST">

@csrf
@method('PUT')

<input type="text" name="name" value="{{ $product->name }}" placeholder="Product Name">

<input type="number" name="quantity" value="{{ $product->quantity }}">

<input type="text" name="price" value="{{ $product->price }}">

<button type="submit">Update</button>

</form>