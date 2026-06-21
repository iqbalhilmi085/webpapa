<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Invoice;

class CheckoutController extends Controller
{
    public function process()
    {
        $userId = 1; // Dummy user ID as per project setup
        
        $carts = Cart::where('user_id', $userId)
            ->with('product')->get();

        if ($carts->count() == 0) {
            return redirect()->route('home')->with('error', 'Keranjang Anda kosong.');
        }

        $total = $carts->sum(fn($c) =>
            $c->product->final_price * $c->quantity
        );

        $order = Order::create([
            'user_id' => $userId,
            'total_price' => $total,
            'status' => 'pending'
        ]);

        foreach ($carts as $cart) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cart->product_id,
                'quantity' => $cart->quantity,
                'price' => $cart->product->final_price
            ]);
        }

        Invoice::create([
            'order_id' => $order->id,
            'invoice_number' => 'INV-' . strtoupper(uniqid()),
            'payment_status' => 'unpaid'
        ]);

        Cart::where('user_id', $userId)->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Pemesanan berhasil!');
    }
}
