<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout()
    {
        $userId = 1;
        $cartItems = \App\Models\Cart::with('product')->where('user_id', $userId)->get();

        if ($cartItems->count() == 0) {
            return redirect()->route('home')->with('error', 'Keranjang Anda kosong.');
        }

        $totalPrice = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });

        // 1. Create Order
        $order = \App\Models\Order::create([
            'user_id' => $userId,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        // 2. Create Order Items
        foreach ($cartItems as $item) {
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
        }

        // 3. Create Invoice
        $invoice = \App\Models\Invoice::create([
            'order_id' => $order->id,
            'invoice_number' => 'INV-' . time() . '-' . $order->id,
            'payment_status' => 'unpaid',
        ]);

        // 4. Clear Cart
        \App\Models\Cart::where('user_id', $userId)->delete();

        return redirect()->route('order.success', $order->id)->with('success', 'Pemesanan berhasil! Silakan selesaikan pembayaran.');
    }

    public function success($id)
    {
        $order = \App\Models\Order::with(['items.product', 'invoice'])->findOrFail($id);
        return view('order.success', compact('order'));
    }
}
