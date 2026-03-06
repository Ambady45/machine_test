<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
       public function index()
    {
          $warehouses = Warehouse::all();
    return view('warehouse.index',compact('warehouses'));
}

        public function create()
        {
            return view('warehouse.create');
        }

        public function store(Request $request)
        {
            Warehouse::create($request->all());

            return redirect()->route('warehouse.index');
        }

        public function edit($id)
        {
            $warehouse = Warehouse::find($id);
            return view('warehouse.edit',compact('warehouse'));
        }

        public function update(Request $request,$id)
        {
                $warehouse = Warehouse::findOrFail($id);

    $warehouse->update([
        'name' => $request->name,
        'location' => $request->location
    ]);

            return redirect()->route('warehouses.index')
           ->with('success','Warehouse Updated Successfully');
        }

        public function destroy($id)
        {
            Warehouse::destroy($id);
            return redirect()->back();
        }

}
