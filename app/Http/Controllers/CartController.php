<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $carts = Cart::with('product')->where('user_id', $user->id)->get();

        $subtotal = $carts->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        // Cek status Member (mendukung kolom is_member maupun role = 'member')
        $hasOrders = Order::where('user_id', $user->id)->exists();
        $isMember = $user->is_member || $user->role === 'member';

        if ($isMember) {
            $discountPercent = 15;
            $discountLabel = 'Diskon Member Setia (15%)';
        } elseif (!$hasOrders) {
            $discountPercent = 10;
            $discountLabel = 'Diskon Pelanggan Baru (10%)';
        } else {
            $discountPercent = 0;
            $discountLabel = 'Diskon';
        }

        $discountAmount = round($subtotal * ($discountPercent / 100));

        return view('shop.cart', compact(
            'carts',
            'subtotal',
            'discountPercent',
            'discountLabel',
            'discountAmount'
        ));
    }

    public function store(Request $request, Product $product)
    {
        $request->validate([
            'size' => 'required|string|max:20',
            'quantity' => 'required|integer|min:1|max:' . $product->stock,
        ]);

        if ($product->stock < 1) {
            return back()->with('error', 'Maaf, stok produk ini sedang habis.');
        }

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->where('size', $request->size)
            ->first();

        if ($cart) {
            $newQty = min($cart->quantity + $request->quantity, $product->stock);
            $cart->update(['quantity' => $newQty]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'size' => $request->size,
                'quantity' => $request->quantity,
            ]);
        }

        if ($request->input('action') === 'buy_now') {
            return redirect()->route('cart.index')->with('success', 'Produk siap di-checkout!');
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang belanja.');
    }

    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cart->product->stock,
        ]);

        $cart->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Jumlah produk di keranjang diperbarui.');
    }

    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}