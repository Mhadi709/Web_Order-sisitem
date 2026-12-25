<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function show(Request $request): View
    {
        $cart = $request->session()->get('cart', []);
        $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = [];
        $totalCents = 0;

        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);

            if (! $product || ! $product->is_active) {
                unset($cart[$productId]);

                continue;
            }

            $lineCents = (int) round((float) $product->price * 100) * $quantity;
            $totalCents += $lineCents;
            $items[] = ['product' => $product, 'quantity' => $quantity, 'line_total' => $lineCents / 100];
        }

        $request->session()->put('cart', $cart);

        return view('cart.show', [
            'items' => $items,
            'total' => $totalCents / 100,
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        abort_unless($product->is_active, 404);
        $cart = $request->session()->get('cart', []);
        $newQuantity = ($cart[$product->id] ?? 0) + $data['quantity'];

        if ($newQuantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Stok tersedia hanya {$product->stock} unit.",
            ]);
        }

        $cart[$product->id] = $newQuantity;
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.show')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);
        abort_unless($product->is_active, 404);

        if ($data['quantity'] > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Stok tersedia hanya {$product->stock} unit.",
            ]);
        }

        $cart = $request->session()->get('cart', []);
        $cart[$product->id] = $data['quantity'];
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.show')->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.show')->with('success', 'Produk dihapus dari keranjang.');
    }
}
