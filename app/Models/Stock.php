<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = [
        'product_id',
        'before_stock',
        'after_stock',
        'type',
        'reason',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }




}
