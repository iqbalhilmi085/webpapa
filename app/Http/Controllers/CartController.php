<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        $productId = $request->product_id;
        $quantity = $request->quantity ?? 1;

        // For now, since we don't have auth, we'll use session or a dummy user_id
        // In a real app, use auth()->id()
        $userId = 1; // Assuming a default user exists for demo

        $cartItem = \App\Models\Cart::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            \App\Models\Cart::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->back()->with('success', 'Paket berhasil ditambahkan ke keranjang!');
    }

    public function index()
    {
        $userId = 1;
        $cartItems = \App\Models\Cart::with('product')->where('user_id', $userId)->get();
        $total = $cartItems->sum(function($item) {
            return $item->product->final_price * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function remove($id)
    {
        \App\Models\Cart::where('user_id', 1)->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Paket berhasil dihapus dari keranjang.');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        
        $cartItem = \App\Models\Cart::where('user_id', 1)->where('id', $id)->first();
        if ($cartItem) {
            $cartItem->quantity = $request->quantity;
            $cartItem->save();
        }

        return redirect()->back()->with('success', 'Jumlah paket berhasil diperbarui.');
    }
}
