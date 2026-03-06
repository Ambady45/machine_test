<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StoreProductController extends Controller
{
            public function create()
        {
            $stores = Store::all();
            $products = Product::all();

            return view('store_products.create',compact('stores','products'));
        }

        public function store(Request $request)
        {

        $product = Product::find($request->product_id);

        if($product->quantity < $request->quantity){

        return back()->with('error','Not enough stock');

        }

        StoreProduct::create([

        'store_id'=>$request->store_id,
        'product_id'=>$request->product_id,
        'quantity'=>$request->quantity

        ]);

        $product->quantity = $product->quantity - $request->quantity;

        $product->save();

        return back()->with('success','Product transferred');

        }

}
