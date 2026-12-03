<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockItem extends Model
{
    public $timestamps = false;
    protected $fillable = ['product_id', 'size', 'quantity'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
