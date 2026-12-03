<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\StockItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    // В сессии: [stock_item_id => количество]
    public function index()
    {
        $cart = session('cart', []);
        $items = StockItem::with('product')->whereIn('id', array_keys($cart))->get()
            ->map(fn ($s) => (object) ['stock' => $s, 'qty' => $cart[$s->id]]);
        $total = $items->sum(fn ($i) => $i->qty * $i->stock->product->price);
        $users = auth()->user()->isStaff() ? User::orderBy('last_name')->get() : collect();
        return view('cart.index', compact('items', 'total', 'users'));
    }

    public function add(Request $r)
    {
        $r->validate(['stock_item_id' => 'required|exists:stock_items,id', 'quantity' => 'required|integer|min:1'],
            ['stock_item_id.required' => 'Выберите размер', 'quantity.min' => 'Некорректное количество']);
        $s = StockItem::findOrFail($r->stock_item_id);
        $cart = session('cart', []);
        $want = ($cart[$s->id] ?? 0) + (int) $r->quantity;
        if ($want > $s->quantity) {
            return back()->withErrors(['quantity' => 'Недостаточно товара на складе']);
        }
        $cart[$s->id] = $want;
        session(['cart' => $cart]);
        return redirect()->route('cart.index')->with('ok', 'Товар добавлен в корзину');
    }

    public function update(Request $r, StockItem $stockItem)
    {
        $r->validate(['quantity' => 'required|integer|min:1|max:' . $stockItem->quantity]);
        $cart = session('cart', []);
        $cart[$stockItem->id] = (int) $r->quantity;
        session(['cart' => $cart]);
        return back();
    }

    public function destroy(StockItem $stockItem)
    {
        $cart = session('cart', []);
        unset($cart[$stockItem->id]);
        session(['cart' => $cart]);
        return back();
    }

    public function checkout(Request $r)
    {
        $cart = session('cart', []);
        if (!$cart) return back();
        $me = $r->user();
        $customer = $me->isStaff() && $r->filled('customer_id') ? User::findOrFail($r->customer_id) : $me;

        DB::transaction(function () use ($cart, $customer) {
            $order = Order::create(['ordered_at' => now()->toDateString(), 'user_id' => $customer->id, 'customer_name' => $customer->full_name]);
            foreach ($cart as $id => $qty) {
                $s = StockItem::with('product')->lockForUpdate()->findOrFail($id);
                if ($s->quantity < $qty) {
                    throw ValidationException::withMessages(['cart' => "Недостаточно товара: {$s->product->name}, размер {$s->size}"]);
                }
                $s->decrement('quantity', $qty);
                $order->items()->create(['stock_item_id' => $s->id, 'quantity' => $qty, 'price' => $s->product->price]);
            }
        });

        session()->forget('cart');
        return redirect()->route($me->isStaff() ? 'orders.index' : 'profile')->with('ok', 'Заказ оформлен');
    }
}
