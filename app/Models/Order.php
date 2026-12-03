<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['ordered_at', 'user_id', 'customer_name'];

    protected function casts(): array
    {
        return ['ordered_at' => 'date'];
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTotalAttribute(): int
    {
        return (int) $this->items->sum(fn ($i) => $i->quantity * $i->price);
    }
}
