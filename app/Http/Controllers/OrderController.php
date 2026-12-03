<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')->orderByDesc('id')->get();
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $u = auth()->user();
        abort_unless($u->isStaff() || $order->user_id === $u->id, 403);
        $order->load('items.stockItem.product');
        return view('orders.show', compact('order'));
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            foreach ($order->items as $i) {
                $i->stockItem->increment('quantity', $i->quantity); // возвращаем товар на склад
            }
            $order->delete();
        });
        return redirect()->route('orders.index')->with('ok', "Заказ №{$order->id} удалён");
    }

    // Только администратор
    public function edit(Order $order)
    {
        $order->load('items.stockItem.product');
        $users = User::orderBy('last_name')->get();
        return view('orders.edit', compact('order', 'users'));
    }

    public function update(Request $r, Order $order)
    {
        $r->validate(['customer_id' => 'required|exists:users,id', 'qty' => 'required|array', 'qty.*' => 'integer|min:1']);
        DB::transaction(function () use ($r, $order) {
            $left = 0;
            foreach ($order->items()->with('stockItem.product')->get() as $i) {
                if ($r->has("remove.{$i->id}")) {
                    $i->stockItem->increment('quantity', $i->quantity);
                    $i->delete();
                    continue;
                }
                $new = (int) $r->input("qty.{$i->id}", $i->quantity);
                $delta = $new - $i->quantity;
                $s = $i->stockItem()->lockForUpdate()->first();
                if ($delta > $s->quantity) {
                    throw ValidationException::withMessages(['qty' => "Недостаточно товара: {$s->product->name}, размер {$s->size}"]);
                }
                $s->quantity -= $delta;
                $s->save();
                $i->update(['quantity' => $new]);
                $left++;
            }
            if ($left === 0) {
                throw ValidationException::withMessages(['qty' => 'В заказе должна остаться хотя бы одна позиция (или удалите заказ)']);
            }
            $c = User::findOrFail($r->customer_id);
            $order->update(['user_id' => $c->id, 'customer_name' => $c->full_name]);
        });
        return redirect()->route('orders.index')->with('ok', 'Заказ сохранён');
    }
}
