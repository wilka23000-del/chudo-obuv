<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    public $timestamps = false;
    protected $fillable = ['order_id', 'stock_item_id', 'quantity', 'price'];

    public function stockItem()
    {
        return $this->belongsTo(StockItem::class);
    }
}
