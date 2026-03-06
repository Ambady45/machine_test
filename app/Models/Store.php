<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasFactory;
     protected $fillable=['name','location'];

  /*  public function products()
    {
        return $this->belongsToMany(Product::class,'store_products')
                ->withPivot('quantity');
    }*/
    public function products()
{
    return $this->hasMany(StoreProduct::class);
}
public function storeProducts()
{
    return $this->hasMany(StoreProduct::class);
}

}
