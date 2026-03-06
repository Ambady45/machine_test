<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\StoreProduct;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    
        public function index()
    {
       
        $stores = Store::with('storeProducts.product')->get();
    return view('stores.index', compact('stores'));
    }

    public function create()
    {
        $warehouses = Warehouse::all();
        return view('stores.create', compact('warehouses'));
    }

    public function store(Request $request)
    {
    $store = Store::create([
        'name' => $request->name,
        'location' => $request->location,
        'warehouse_id' => $request->warehouse_id
    ]);

    return redirect()->route('stores.index');
}

    public function show($id)
    {
        $store = Store::findOrFail($id);
        $products = StoreProduct::where('store_id',$id)->get();

        return view('stores.show',compact('store','products'));
    }

    public function edit($id)
    {
        $store = Store::findOrFail($id);
        return view('stores.edit',compact('store'));
    }

    public function update(Request $request,$id)
    {
        $store = Store::findOrFail($id);

        $store->update([
            'name'=>$request->name
        ]);

        return redirect()->route('stores.index');
    }

    public function destroy($id)
    {
        $store = Store::findOrFail($id);
        $store->delete();

        return redirect()->route('stores.index');
    }
  
   
public function addProductForm($store_id)
{
    $store = Store::findOrFail($store_id);

    // get products with quantity > 0
    $products = Product::where('quantity','>',0)->get();

    return view('stores.add-product', compact('store','products'));
}


public function saveProduct(Request $request, $store_id)
{
    $product = Product::findOrFail($request->product_id);

    if($request->quantity > $product->quantity){
        return back()->with('error','Not enough quantity in warehouse');
    }

    // add to store
    StoreProduct::create([
        'store_id' => $store_id,
        'product_id' => $request->product_id,
        'quantity' => $request->quantity
    ]);

    // decrease warehouse quantity
    $product->quantity -= $request->quantity;
    $product->save();

    return redirect()->route('store.index')->with('success','Product added to store');
}
}
