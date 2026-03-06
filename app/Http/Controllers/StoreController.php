<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    
     public function index()
    {
        $stores = Store::all();
        return view('stores.index', compact('stores'));
    }

    public function create()
    {
        return view('stores.create');
    }

    public function store(Request $request)
    {
        Store::create($request->only('name'));
        return redirect()->route('stores.index');
    }

    public function show(Store $store)
    {
        $products = Product::all();
        return view('stores.show', compact('store','products'));
    }

    public function addProduct(Request $request, Store $store, Product $product)
    {
        $quantity = $request->quantity;

        if ($product->quantity < $quantity) {
            return back()->with('error','Not enough stock');
        }

        $product->decrement('quantity', $quantity);
        $store->products()->attach($product->id, ['quantity' => $quantity]);

        return redirect()->route('stores.show', $store);
    }
}
