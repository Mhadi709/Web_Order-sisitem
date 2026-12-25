<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if ($cart === []) {
            return redirect()->route('cart.show')->with('error', 'Keranjang Anda masih kosong.');
        }

        $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);

            if (! $product || ! $product->is_active || $quantity > $product->stock) {
                return redirect()->route('cart.show')
                    ->with('error', 'Stok keranjang berubah. Periksa kembali sebelum checkout.');
            }
        }

        return view('checkout.show', compact('cart', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
        ]);
        $cart = $request->session()->get('cart', []);

        if ($cart === []) {
            return redirect()->route('cart.show')->with('error', 'Keranjang Anda masih kosong.');
        }

        $order = DB::transaction(function () use ($request, $data, $cart): Order {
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

            foreach ($cart as $productId => $quantity) {
                $product = Product::query()->lockForUpdate()->find($productId);

                if (! $product || ! $product->is_active || $quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'Produk berubah atau stok tidak lagi mencukupi. Periksa kembali keranjang.',
                    ]);
                }

                $unitCents = (int) round((float) $product->price * 100);
                $lineCents = $unitCents * $quantity;
                $totalCents += $lineCents;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'unit_price' => number_format($unitCents / 100, 2, '.', ''),
                    'line_total' => number_format($lineCents / 100, 2, '.', ''),
                ]);

                $product->decrement('stock', $quantity);
            }

            $order->update(['total_amount' => number_format($totalCents / 100, 2, '.', '')]);

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan dibuat. Lanjutkan pembayaran simulasi.');
    }
}
