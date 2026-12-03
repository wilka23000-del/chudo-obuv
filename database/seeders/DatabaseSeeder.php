<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\StockItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = fn (string $f) => json_decode(file_get_contents(database_path("seeders/data/$f.json")), true);
        $roles = ['Администратор' => 'admin', 'Менеджер' => 'manager'];

        $byName = [];
        foreach ($data('users') as $u) {
            $user = User::create([
                'last_name' => $u['ln'], 'first_name' => $u['fn'], 'middle_name' => $u['mn'],
                'login' => $u['login'], 'role' => $roles[$u['role']] ?? 'user',
                'password' => '123456', // пароль по умолчанию (хэшируется автоматически)
            ]);
            $byName[$user->full_name] = $user->id;
        }

        foreach ($data('products') as $p) { // id товаров идут подряд: 1..31
            $prod = Product::create([
                'category' => $p['c'], 'subcategory' => $p['sc'], 'image' => $p['img'], 'name' => $p['n'],
                'manufacturer' => $p['pr'], 'description' => $p['d'], 'composition' => $p['m'], 'price' => $p['price'],
            ]);
            foreach ($p['s'] as $size => $qty) {
                StockItem::create(['product_id' => $prod->id, 'size' => (string) $size, 'quantity' => $qty]);
            }
        }

        foreach ($data('orders') as $o) { // остатки уже учитывают эти заказы, поэтому склад не списываем
            $order = Order::create(['ordered_at' => $o['date'], 'customer_name' => $o['fio'], 'user_id' => $byName[$o['fio']] ?? null]);
            foreach ($o['items'] as $i) {
                $s = StockItem::where('product_id', $i['pid'])->where('size', (string) $i['size'])->firstOrFail();
                $order->items()->create(['stock_item_id' => $s->id, 'quantity' => $i['qty'], 'price' => $i['price']]);
            }
        }
    }
}
