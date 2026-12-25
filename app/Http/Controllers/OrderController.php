<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()->withCount('items')->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        $order->load(['items', 'user']);

        return view('orders.show', compact('order'));
    }

    public function pay(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        DB::transaction(function () use ($order): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->payment_status !== 'pending' || $lockedOrder->status !== 'pending_payment') {
                throw ValidationException::withMessages([
                    'payment' => 'Pesanan ini tidak dapat dibayar lagi.',
                ]);
            }

            $lockedOrder->update([
                'payment_status' => 'paid',
                'status' => 'processing',
            ]);
        });

        return redirect()->route('orders.show', $order)->with('success', 'Pembayaran simulasi berhasil.');
    }
}
