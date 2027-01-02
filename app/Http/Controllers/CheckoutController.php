<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $cart = Cart::items($request->session()->get('cart', []));

        if ($cart === []) {
            return redirect()->route('cart.show')->with('error', 'Keranjang Anda masih kosong.');
        }

        $products = Product::query()
            ->with('variants')
            ->whereIn('id', array_column($cart, 'product_id'))
            ->get()
            ->keyBy('id');
        $availableVariants = $products->flatMap(fn (Product $product) => $product->variants);
        $productQuantities = [];
        $variantQuantities = [];
        $cartItems = [];

        foreach ($cart as $line) {
            $product = $products->get($line['product_id']);

            if (! $product || ! $product->is_active) {
                return redirect()->route('cart.show')
                    ->with('error', 'Stok keranjang berubah. Periksa kembali sebelum checkout.');
            }

            $variant = $line['variant_id'] === null
                ? null
                : $product->variants->firstWhere('id', $line['variant_id']);

            if ($line['variant_id'] !== null && ! $variant) {
                return redirect()->route('cart.show')
                    ->with('error', 'Ukuran produk di keranjang sudah tidak tersedia.');
            }

            $productQuantities[$product->id] = ($productQuantities[$product->id] ?? 0) + $line['quantity'];
            if ($variant) {
                $variantQuantities[$variant->id] = ($variantQuantities[$variant->id] ?? 0) + $line['quantity'];
            }

            $unitPrice = $variant?->price ?? $product->price;
            $cartItems[] = [
                'product' => $product,
                'variant' => $variant,
                'quantity' => $line['quantity'],
                'sugar_level' => $line['sugar_level'],
                'order_note' => $line['order_note'],
                'line_total' => (int) round((float) $unitPrice * 100) * $line['quantity'],
            ];
        }

        foreach ($productQuantities as $productId => $quantity) {
            if ($quantity > $products->get($productId)->stock) {
                return redirect()->route('cart.show')
                    ->with('error', 'Stok keranjang berubah. Periksa kembali sebelum checkout.');
            }
        }

        foreach ($variantQuantities as $variantId => $quantity) {
            $variant = $availableVariants->firstWhere('id', $variantId);

            if (! $variant || $quantity > $variant->stock) {
                return redirect()->route('cart.show')
                    ->with('error', 'Stok ukuran produk berubah. Periksa kembali sebelum checkout.');
            }
        }

        return view('checkout.show', compact('cartItems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
        ]);
        $cart = Cart::items($request->session()->get('cart', []));

        if ($cart === []) {
            return redirect()->route('cart.show')->with('error', 'Keranjang Anda masih kosong.');
        }

        $order = DB::transaction(function () use ($request, $data, $cart): Order {
            $productQuantities = [];
            $variantQuantities = [];

            foreach ($cart as $line) {
                $productQuantities[$line['product_id']] = ($productQuantities[$line['product_id']] ?? 0) + $line['quantity'];
                if ($line['variant_id'] !== null) {
                    $variantQuantities[$line['variant_id']] = ($variantQuantities[$line['variant_id']] ?? 0) + $line['quantity'];
                }
            }

            $products = Product::query()
                ->whereIn('id', array_keys($productQuantities))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $variants = ProductVariant::query()
                ->whereIn('id', array_keys($variantQuantities))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($productQuantities as $productId => $quantity) {
                $product = $products->get($productId);

                if (! $product || ! $product->is_active || $quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'Produk berubah atau stok tidak lagi mencukupi. Periksa kembali keranjang.',
                    ]);
                }
            }

            foreach ($variantQuantities as $variantId => $quantity) {
                $variant = $variants->get($variantId);

                if (! $variant || ! $variant->is_active || $quantity > $variant->stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'Ukuran produk berubah atau stok tidak lagi mencukupi. Periksa kembali keranjang.',
                    ]);
                }
            }

            foreach ($cart as $line) {
                if ($line['variant_id'] === null) {
                    continue;
                }

                $variant = $variants->get($line['variant_id']);

                if (! $variant || $variant->product_id !== $line['product_id']) {
                    throw ValidationException::withMessages([
                        'cart' => 'Ukuran produk di keranjang tidak valid. Periksa kembali keranjang.',
                    ]);
                }
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'total_amount' => '0.00',
                'status' => 'pending_payment',
                'payment_status' => 'pending',
                'pickup_location' => 'Outlet Senopati, Jakarta Selatan',
                'phone' => $data['phone'] ?: $request->user()->phone,
            ]);
            $order->update([
                'pickup_code' => 'LS-'.str_pad((string) $order->id, 6, '0', STR_PAD_LEFT),
            ]);
            $totalCents = 0;

            foreach ($cart as $line) {
                $product = $products->get($line['product_id']);
                $variant = $line['variant_id'] === null ? null : $variants->get($line['variant_id']);
                $unitCents = (int) round((float) ($variant?->price ?? $product->price) * 100);
                $lineCents = $unitCents * $line['quantity'];
                $totalCents += $lineCents;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name' => $product->name,
                    'variant_name' => $variant?->name,
                    'sugar_level' => $line['sugar_level'],
                    'order_note' => $line['order_note'],
                    'quantity' => $line['quantity'],
                    'unit_price' => number_format($unitCents / 100, 2, '.', ''),
                    'line_total' => number_format($lineCents / 100, 2, '.', ''),
                ]);
            }

            foreach ($productQuantities as $productId => $quantity) {
                $products->get($productId)->decrement('stock', $quantity);
            }
            foreach ($variantQuantities as $variantId => $quantity) {
                $variants->get($variantId)->decrement('stock', $quantity);
            }

            $order->update(['total_amount' => number_format($totalCents / 100, 2, '.', '')]);

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan dibuat. Lanjutkan pembayaran simulasi.');
    }
}
