<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
     protected $fillable=['warehouse_id','name','quantity','price'];

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
    
    
}


