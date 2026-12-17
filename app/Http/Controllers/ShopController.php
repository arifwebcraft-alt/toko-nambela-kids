<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        // Ambil 10 kategori beserta 1 produk pertama untuk foto mini kategori ala Shopee
        $categories = Category::withCount('products')
            ->with(['products' => fn($q) => $q->whereNotNull('image')->limit(1)])
            ->get();

        $query = Product::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withSum('orderItems', 'quantity')
            ->where('stock', '>', 0);

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->get();

        return view('shop.index', compact('products', 'categories'));
    }

    public function show(string $slug)
    {
        $product = Product::with(['category', 'reviews.user'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withSum('orderItems', 'quantity')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('shop.show', compact('product'));
    }

    public function addToCart(Request $request, Product $product)
    {
        if ($product->stock < 1) {
            return back()->with('error', 'Maaf, stok produk ini sedang habis.');
        }

        $request->validate([
            'size' => 'required|string|max:20',
            'quantity' => 'required|integer|min:1|max:' . $product->stock,
        ]);

        // Hitung total seluruh ukuran produk ini yang sudah ada di keranjang user
        $existingTotalInCart = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->sum('quantity');

        if (($existingTotalInCart + $request->quantity) > $product->stock) {
            $sisaBolehTambah = max(0, $product->stock - $existingTotalInCart);
            return back()->with('error', "Stok tidak mencukupi! Anda sudah memiliki {$existingTotalInCart} pcs di keranjang (sisa stok tersedia untuk ditambah: {$sisaBolehTambah} pcs).");
        }

        $cartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->where('size', $request->size)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $request->quantity);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'size' => $request->size,
                'quantity' => $request->quantity,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }
}