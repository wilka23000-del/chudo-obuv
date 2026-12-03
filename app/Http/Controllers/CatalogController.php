<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $r)
    {
        $q = Product::with('stockItems');

        // Поиск, фильтры и сортировка — только для авторизованных
        if (auth()->check()) {
            if ($s = trim((string) $r->q)) {
                $q->where(fn ($w) => $w->where('name', 'like', "%$s%")
                    ->orWhere('description', 'like', "%$s%")
                    ->orWhere('manufacturer', 'like', "%$s%"));
            }
            foreach (['category', 'subcategory', 'manufacturer'] as $f) {
                if ($r->filled($f)) $q->where($f, $r->$f);
            }
            match ($r->sort) {
                'price_asc' => $q->orderBy('price'),
                'price_desc' => $q->orderByDesc('price'),
                'name' => $q->orderBy('name'),
                default => $q->orderBy('id'),
            };
        }

        return view('catalog.index', [
            'products' => $q->get(),
            'categories' => Product::distinct()->orderBy('category')->pluck('category'),
            'subcategories' => Product::distinct()->orderBy('subcategory')->pluck('subcategory'),
            'manufacturers' => Product::distinct()->orderBy('manufacturer')->pluck('manufacturer'),
        ]);
    }

    public function show(Product $product)
    {
        $product->load('stockItems');
        $stock = $product->stockItems->sortBy(fn ($s) => (float) $s->size)->values();
        return view('catalog.show', compact('product', 'stock'));
    }
}
