<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $orders = Order::with('items')->where('user_id', auth()->id())->orderByDesc('id')->get();
        return view('profile.show', compact('orders'));
    }

    public function update(Request $r)
    {
        $d = $r->validate(['last_name' => 'required|string|max:100', 'first_name' => 'required|string|max:100', 'middle_name' => 'nullable|string|max:100'],
            ['last_name.required' => 'Укажите фамилию', 'first_name.required' => 'Укажите имя']);
        $u = $r->user();
        $old = $u->full_name;
        $u->update($d);
        Order::where('user_id', $u->id)->where('customer_name', $old)->update(['customer_name' => $u->fresh()->full_name]);
        return back()->with('ok', 'Данные сохранены');
    }

    public function password(Request $r)
    {
        $r->validate(['current' => 'required', 'new' => 'required|min:4'], ['new.min' => 'Новый пароль — не короче 4 символов']);
        if (!Hash::check($r->current, $r->user()->password)) {
            return back()->withErrors(['current' => 'Текущий пароль неверен']);
        }
        $r->user()->update(['password' => $r->new]);
        return back()->with('ok', 'Пароль изменён');
    }
}
