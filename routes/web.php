<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/




Route::get('/', function () {
    return redirect('/login');

});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth','verified'])->name('dashboard');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
     
    Route::middleware(['auth'])->group(function () {

Route::resource('warehouse',WarehouseController::class);

//Route::resource('products',ProductController::class);

Route::resource('stores',StoreController::class);
Route::resource('warehouses', WarehouseController::class);
Route::get('/warehouses/{id}/products', [ProductController::class,'index']) ->name('warehouses.products');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
//Route::get('/warehouse/{id}/products', [ProductController::class,'warehouseProducts'])->name('warehouse.products');
Route::get('/products/{warehouse_id}', [ProductController::class,'index'])->name('products.index');
//Route::get('/products/{warehouse_id}', [ProductController::class,'index'])->name('products.index');
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductController::class,'update'])->name('products.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
//Route::resource('stores', StoreController::class);
//Route::get('/store/index', [StoreController::class,'index'])->name('store.index');
Route::resource('store', StoreController::class);
Route::get('/stores/{store}/add-product', [StoreController::class, 'addProductForm'])->name('stores.addProductForm');

Route::post('/stores/{store}/add-product', [StoreController::class, 'saveProduct'])->name('stores.saveProduct');


});

require __DIR__.'/auth.php';
