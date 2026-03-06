<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;


class ProductController extends Controller
{
     public function index()
    {
        $products = Product::with('warehouse')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $warehouses = Warehouse::all();
        return view('products.create', compact('warehouses'));
    }

    public function store(Request $request)
    {
        Product::create($request->only('name','quantity','warehouse_id'));
        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        $warehouses = Warehouse::all();
        return view('products.edit', compact('product','warehouses'));
    }

    public function update(Request $request, Product $product)
    {
        $product->update($request->only('name','quantity','warehouse_id'));
        return redirect()->route('products.index');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index');
    }
}
