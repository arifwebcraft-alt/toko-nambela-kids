<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        $categories = Category::all();
        return view('admin.products.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
            $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:150',
            'description' => 'nullable|string',
            'cost_price'  => 'required|numeric|min:0',
            'price'       => 'required|numeric|gte:cost_price',
            'stock'       => 'required|integer|min:0',
            'sizes'       => 'required|array|min:1',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_2'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_3'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'price.gte' => 'Harga jual tidak boleh lebih rendah daripada Harga Modal (HPP) agar toko tidak merugi!',
        ]);

        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(4),
            'description' => $request->description,
            'cost_price' => $request->cost_price,
            'price' => $request->price,
            'stock' => $request->stock,
            'sizes' => implode(', ', $request->sizes),
            'image' => $request->hasFile('image') ? $request->file('image')->store('products', 'public') : null,
            'image_2' => $request->hasFile('image_2') ? $request->file('image_2')->store('products', 'public') : null,
            'image_3' => $request->hasFile('image_3') ? $request->file('image_3')->store('products', 'public') : null,
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name'        => 'required|string|max:150',
        'description' => 'nullable|string',
        'cost_price'  => 'required|numeric|min:0',
        'price'       => 'required|numeric|gte:cost_price',
        'stock'       => 'required|integer|min:0',
        'sizes'       => 'required|array|min:1',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'image_2'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'image_3'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ], [
        'price.gte' => 'Harga jual tidak boleh lebih rendah daripada Harga Modal (HPP) agar toko tidak merugi!',
    ]);

        $data = $request->only(['category_id', 'name', 'description', 'cost_price', 'price', 'stock']);
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(4);
        $data['sizes'] = implode(', ', $request->sizes);

        foreach (['image', 'image_2', 'image_3'] as $field) {
            if ($request->hasFile($field)) {
                if ($product->$field) {
                    Storage::disk('public')->delete($product->$field);
                }
                $data[$field] = $request->file($field)->store('products', 'public');
            }
        }

        $product->update($data);

        return back()->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        foreach (['image', 'image_2', 'image_3'] as $field) {
            if ($product->$field) {
                Storage::disk('public')->delete($product->$field);
            }
        }
        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus!');
    }
}