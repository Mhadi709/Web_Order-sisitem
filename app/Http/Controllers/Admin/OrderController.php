<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()->with('user')->latest()->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:ready,completed,cancelled'],
        ]);

        DB::transaction(function () use ($order, $data): void {
            $lockedOrder = Order::query()->with('items')->lockForUpdate()->findOrFail($order->id);
            $nextStatus = $data['status'];

            if ($nextStatus === 'cancelled') {
                if ($lockedOrder->payment_status !== 'pending' || $lockedOrder->status !== 'pending_payment') {
                    throw ValidationException::withMessages([
                        'status' => 'Hanya pesanan yang belum dibayar yang dapat dibatalkan.',
                    ]);
                }

                foreach ($lockedOrder->items as $item) {
                    if ($item->product_id !== null) {
                        Product::query()->whereKey($item->product_id)->increment('stock', $item->quantity);
                    }

                    if ($item->product_variant_id !== null) {
                        ProductVariant::query()->whereKey($item->product_variant_id)->increment('stock', $item->quantity);
                    }
                }
            } elseif ($lockedOrder->payment_status !== 'paid'
                || ($nextStatus === 'ready' && $lockedOrder->status !== 'processing')
                || ($nextStatus === 'completed' && $lockedOrder->status !== 'ready')) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status pesanan tidak valid.',
                ]);
            }

            $lockedOrder->update(['status' => $nextStatus]);
        });

        return redirect()->route('admin.orders.index')->with('success', 'Status pesanan diperbarui.');
    }
}
