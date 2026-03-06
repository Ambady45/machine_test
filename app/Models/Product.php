<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name','quantity','warehouse_id'];

    public function warehouse() {
        return $this->belongsTo(Warehouse::class);
    }

    public function stores() {
        return $this->belongsToMany(Store::class)->withPivot('quantity')->withTimestamps();
    }
}


