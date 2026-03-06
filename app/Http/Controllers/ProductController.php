<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;


class ProductController extends Controller
{
   
    public function index($warehouse_id)
    {
   
   $warehouse = Warehouse::findOrFail($warehouse_id);

    $products = Product::where('warehouse_id',$warehouse_id)->get();

    return view('products.index', compact('products','warehouse'));
        }

            public function create()
            {
                 $warehouses = Warehouse::all();
                return view('products.create',compact('warehouses'));
            }

            public function store(Request $request)
            {
                Product::create($request->all());

                return redirect()->route('products.index');
            }

            public function edit($id)
            {
                $product = Product::findOrFail($id);

             return view('products.edit', compact('product'));
            }

            public function update(Request $request,$id)
            {
                 $product = Product::findOrFail($id);

    $product->update([
        'name' => $request->name,
        'quantity' => $request->quantity,
        'price' => $request->price
    ]);

    return redirect()->route('products.index', $product->warehouse_id);

    
    }
            public function destroy($id){
             $product = Product::findOrFail($id);
              $product->delete();

    return redirect()->route('products.index');
}

public function warehouseProducts($id)
{
    $warehouse = Warehouse::findOrFail($id);

    $products = Product::where('warehouse_id',$id)->get();

    return view('products.index', compact('products','warehouse'));
}

}
