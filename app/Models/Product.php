<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category', 'subcategory', 'image', 'name', 'manufacturer', 'description', 'composition', 'price'];

    public function stockItems()
    {
        return $this->hasMany(StockItem::class);
    }

    // Суммарное количество по всем размерам (используйте with('stockItems'))
    public function getTotalStockAttribute(): int
    {
        return (int) $this->stockItems->sum('quantity');
    }
}
