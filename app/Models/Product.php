<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['supplier_id','sku','name', 'slug','description','price','status','category_id','image','quantity','discount'];


public function category()
    {
        return $this->belongsTo(Category::class);
    }

public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function Order(){
        return $this->hasMany(Order::class);
    }

}
