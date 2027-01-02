<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function show(Request $request): View
    {
        $cart = Cart::normalize($request->session()->get('cart', []));
        $lines = Cart::items($cart);
        $products = Product::query()
            ->with('variants')
            ->whereIn('id', array_column($lines, 'product_id'))
            ->get()
            ->keyBy('id');
        $items = [];
        $totalCents = 0;
        $validCart = [];

        foreach ($lines as $line) {
            $product = $products->get($line['product_id']);

            if (! $product || ! $product->is_active) {
                continue;
            }

            $variant = $line['variant_id'] === null
                ? null
                : $product->variants->firstWhere('id', $line['variant_id']);

            if ($line['variant_id'] !== null && ! $variant) {
                continue;
            }

            $validCart[$line['line_key']] = Cart::sessionValue($line);
            $unitPrice = $variant?->price ?? $product->price;
            $lineCents = (int) round((float) $unitPrice * 100) * $line['quantity'];
            $totalCents += $lineCents;
            $items[] = [
                'product' => $product,
                'variant' => $variant,
                'line_key' => $line['line_key'],
                'quantity' => $line['quantity'],
                'sugar_level' => $line['sugar_level'],
                'order_note' => $line['order_note'],
                'max_quantity' => min($product->stock, $variant?->stock ?? $product->stock),
                'unit_price' => $unitPrice,
                'line_total' => $lineCents / 100,
            ];
        }

        $request->session()->put('cart', $validCart);

        return view('cart.show', [
            'items' => $items,
            'total' => $totalCents / 100,
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'variant_id' => ['nullable', 'integer'],
            'sugar_level' => ['nullable', 'in:normal,less,none'],
            'order_note' => ['nullable', 'string', 'max:500'],
        ]);

        abort_unless($product->is_active, 404);
        $cart = Cart::normalize($request->session()->get('cart', []));
        $variant = null;

        if (! empty($data['variant_id'])) {
            $variant = ProductVariant::query()
                ->where('product_id', $product->id)
                ->where('is_active', true)
                ->find($data['variant_id']);

            if (! $variant) {
                throw ValidationException::withMessages([
                    'variant_id' => 'Ukuran produk tidak tersedia.',
                ]);
            }
        }

        if (! $variant && ProductVariant::query()
            ->where('product_id', $product->id)
            ->where('is_active', true)
            ->exists()) {
            throw ValidationException::withMessages([
                'variant_id' => 'Pilih ukuran produk terlebih dahulu.',
            ]);
        }

        $variantId = $variant?->id;
        $sugarLevel = $data['sugar_level'] ?? 'normal';
        $orderNote = trim($data['order_note'] ?? '');
        $lineKey = Cart::lineKey($product->id, $variantId, $sugarLevel, $orderNote);
        $newQuantity = Cart::quantityForProduct($cart, $product->id) + $data['quantity'];

        if ($newQuantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Stok tersedia hanya {$product->stock} unit.",
            ]);
        }

        if ($variant && Cart::quantityForVariant($cart, $variant->id) + $data['quantity'] > $variant->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Stok ukuran {$variant->name} tidak mencukupi.",
            ]);
        }

        $cart[$lineKey] = [
            'product_id' => $product->id,
            'quantity' => ($cart[$lineKey]['quantity'] ?? 0) + $data['quantity'],
            'variant_id' => $variantId,
            'sugar_level' => $sugarLevel,
            'order_note' => $orderNote,
        ];
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.show')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'line_key' => ['required', 'string'],
        ]);
        abort_unless($product->is_active, 404);

        $cart = Cart::normalize($request->session()->get('cart', []));
        $line = collect(Cart::items($cart))->first(
            fn (array $item): bool => $item['line_key'] === $data['line_key']
                && $item['product_id'] === $product->id,
        );

        if (! $line) {
            throw ValidationException::withMessages([
                'line_key' => 'Item keranjang tidak ditemukan.',
            ]);
        }

        $variant = $line['variant_id'] === null
            ? null
            : ProductVariant::query()
                ->where('product_id', $product->id)
                ->where('is_active', true)
                ->find($line['variant_id']);

        if ($line['variant_id'] !== null && ! $variant) {
            throw ValidationException::withMessages([
                'line_key' => 'Ukuran produk di keranjang sudah tidak tersedia.',
            ]);
        }
        $otherProductQuantity = Cart::quantityForProduct($cart, $product->id) - $line['quantity'];
        $otherVariantQuantity = $variant
            ? Cart::quantityForVariant($cart, $variant->id) - $line['quantity']
            : 0;

        if ($otherProductQuantity + $data['quantity'] > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Stok tersedia hanya {$product->stock} unit.",
            ]);
        }

        if ($variant && $otherVariantQuantity + $data['quantity'] > $variant->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Stok ukuran {$variant->name} tidak mencukupi.",
            ]);
        }

        $cart[$line['line_key']]['quantity'] = $data['quantity'];
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.show')->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'line_key' => ['required', 'string'],
        ]);
        $cart = Cart::normalize($request->session()->get('cart', []));
        $line = collect(Cart::items($cart))->first(
            fn (array $item): bool => $item['line_key'] === $data['line_key']
                && $item['product_id'] === $product->id,
        );

        if (! $line) {
            throw ValidationException::withMessages([
                'line_key' => 'Item keranjang tidak ditemukan.',
            ]);
        }

        unset($cart[$line['line_key']]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.show')->with('success', 'Produk dihapus dari keranjang.');
    }
}
