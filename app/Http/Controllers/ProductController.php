<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with('variants')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('id')
            ->paginate(12);
        $cart = Cart::normalize($request->session()->get('cart', []));
        $cartLines = Cart::items($cart);
        $cartProducts = Product::query()
            ->with('variants')
            ->whereIn('id', array_column($cartLines, 'product_id'))
            ->get()
            ->keyBy('id');
        $cartItems = [];
        $cartTotalCents = 0;

        foreach ($cartLines as $line) {
            $product = $cartProducts->get($line['product_id']);

            if (! $product || ! $product->is_active) {
                continue;
            }

            $variant = $line['variant_id'] === null
                ? null
                : $product->variants->firstWhere('id', $line['variant_id']);

            if ($line['variant_id'] !== null && ! $variant) {
                continue;
            }

            $unitPrice = $variant?->price ?? $product->price;
            $lineCents = (int) round((float) $unitPrice * 100) * $line['quantity'];
            $cartTotalCents += $lineCents;
            $cartItems[] = [
                'product' => $product,
                'variant' => $variant,
                'quantity' => $line['quantity'],
                'sugar_level' => $line['sugar_level'],
                'order_note' => $line['order_note'],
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
            'cartCount' => Cart::totalQuantity($cart),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);
        $product->load('variants');
        $relatedProducts = Product::query()
            ->with('variants')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->where('category', $product->category)
            ->whereKeyNot($product->id)
            ->limit(3)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
