<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('id')
            ->paginate(12);
        $cart = $request->session()->get('cart', []);
        $cartProducts = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');
        $cartItems = [];
        $cartTotalCents = 0;

        foreach ($cart as $productId => $quantity) {
            $product = $cartProducts->get($productId);

            if (! $product || ! $product->is_active) {
                continue;
            }

            $lineCents = (int) round((float) $product->price * 100) * $quantity;
            $cartTotalCents += $lineCents;
            $cartItems[] = [
                'product' => $product,
                'quantity' => $quantity,
                'line_total' => $lineCents / 100,
            ];
        }
        $categoryCounts = Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->selectRaw('category, count(*) as products_count')
            ->groupBy('category')
            ->pluck('products_count', 'category');

        return view('products.index', [
            'products' => $products,
            'categoryCounts' => $categoryCounts,
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotalCents / 100,
            'cartCount' => array_sum($cart),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);
        $relatedProducts = Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->where('category', $product->category)
            ->whereKeyNot($product->id)
            ->limit(3)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
