<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkNewOrders()
    {
        $latestOrder = Order::with('user')->latest()->first();

        return response()->json([
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'latest_id' => $latestOrder ? $latestOrder->id : 0,
            'invoice' => $latestOrder ? $latestOrder->invoice_number : '',
            'customer' => $latestOrder && $latestOrder->user ? $latestOrder->user->name : '',
            'total_price' => $latestOrder ? number_format($latestOrder->total_price, 0, ',', '.') : '0',
        ]);
    }

    // ==========================================
    // BAGIAN ADMIN (KELOLA PESANAN MASUK)
    // ==========================================
    public function index()
    {
        $orders = Order::with(['user', 'items.product'])
            ->latest()
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        if ($request->status === 'cancelled' && $order->status !== 'cancelled') {
            foreach ($order->items as $item) {
                $item->product?->increment('stock', $item->quantity);
            }
        }

        $order->update(['status' => $request->status]);

        return back()->with('success', "Status pesanan {$order->invoice_number} berhasil diperbarui.");
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }
        }

        $order->update(['status' => $newStatus]);

        if ($newStatus === 'completed' && $order->user) {
            $completedCount = Order::where('user_id', $order->user_id)
                ->where('status', 'completed')
                ->count();

            if ($completedCount >= 2 && !$order->user->is_member) {
                $order->user->update(['is_member' => true]);
            }
        }

        return back()->with('success', 'Status pesanan ' . $order->invoice_number . ' berhasil diperbarui.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'province' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'courier' => 'required|in:lokal,reguler,express,kargo',
            'shipping_address' => 'required|string|max:500',
            'payment_method' => 'required|in:transfer,ewallet,cod',
            'payment_proof' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = User::findOrFail(Auth::id());
        $carts = Cart::with('product')->where('user_id', $user->id)->get();

        if ($carts->isEmpty()) {
            return back()->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        foreach ($carts as $item) {
            if (!$item->product || $item->product->stock < $item->quantity) {
                return back()->with('error', 'Maaf, stok produk "' . ($item->product->name ?? 'tertentu') . '" tidak mencukupi (tersisa ' . ($item->product->stock ?? 0) . ' pcs).');
            }
        }

        $sumateraProvinces = [
            'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau',
            'Kepulauan Riau', 'Jambi', 'Sumatera Selatan',
            'Bangka Belitung', 'Bengkulu', 'Lampung'
        ];

        $isLuarPulau = !in_array($request->province, $sumateraProvinces);
        $region = $isLuarPulau ? 'luar_pulau' : 'dalam_pulau';

        DB::transaction(function () use ($request, $user, $carts, $isLuarPulau, $region) {
            $baseSubtotal = $carts->sum(fn($item) => $item->product->price * $item->quantity);

            $regionalAdjustment = $isLuarPulau ? round($baseSubtotal * 0.10) : 0;
            $adjustedSubtotal = $baseSubtotal + $regionalAdjustment;

            $hasOrders = Order::where('user_id', $user->id)->exists();
            $isMember = $user->is_member || $user->role === 'member';
            $discountPercent = $isMember ? 15 : (!$hasOrders ? 10 : 0);
            $discountAmount = round($adjustedSubtotal * ($discountPercent / 100));

            $courier = $request->courier;
            if ($isLuarPulau) {
                if ($courier === 'express') {
                    $shippingCost = 65000;
                } elseif ($courier === 'kargo') {
                    $shippingCost = 32000;
                } else {
                    $shippingCost = 45000;
                }
            } else {
                if ($courier === 'lokal' && $request->city === 'Kabupaten Batu Bara') {
                    $shippingCost = 8000;
                } elseif ($courier === 'express') {
                    $shippingCost = 28000;
                } elseif ($courier === 'kargo') {
                    $shippingCost = 12000;
                } else {
                    $shippingCost = 15000;
                }
            }

            $grandTotal = ($adjustedSubtotal - $discountAmount) + $shippingCost;

            $proofPath = $request->hasFile('payment_proof')
                ? $request->file('payment_proof')->store('payments', 'public')
                : null;

            $order = Order::create([
                'user_id' => $user->id,
                'invoice_number' => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
                'total_price' => $grandTotal,
                'shipping_address' => "[Kurir " . strtoupper($courier) . "] " . $request->shipping_address,
                'region' => $region,
                'shipping_cost' => $shippingCost,
                'discount_amount' => $discountAmount,
                'payment_method' => $request->payment_method,
                'payment_proof' => $proofPath,
                'status' => 'pending',
            ]);

            foreach ($carts as $item) {
                $unitPrice = $isLuarPulau ? round($item->product->price * 1.10) : $item->product->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'size' => $item->size,
                    'quantity' => $item->quantity,
                    'price' => $unitPrice,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            Cart::where('user_id', $user->id)->delete();

            if (!$isMember && Order::where('user_id', $user->id)->count() >= 2) {
                $user->update(['is_member' => true]);
            }
        });

        return redirect()->route('orders.my')->with('success', 'Pesanan berhasil dibuat! Silakan pantau status pengiriman Anda.');
    }

    public function myOrders()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $reviewedPairs = Review::where('user_id', Auth::id())
            ->get()
            ->map(fn($r) => $r->order_id . '-' . $r->product_id)
            ->toArray();

        return view('shop.orders', compact('orders', 'reviewedPairs'));
    }

    public function markAsCompleted(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status === 'shipped') {
            $order->update(['status' => 'completed']);
            return back()->with('success', 'Terima kasih! Pesanan telah dikonfirmasi selesai. Silakan beri ulasan produk.');
        }

        return back()->with('error', 'Pesanan belum dapat dikonfirmasi selesai.');
    }

    public function submitReview(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id() || $order->status !== 'completed') {
            abort(403);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        Review::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'order_id' => $order->id,
                'product_id' => $request->product_id,
            ],
            [
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]
        );

        return back()->with('success', 'Ulasan bintang Anda berhasil dikirim! Terima kasih.');
    }

    public function storeReview(Request $request, Order $order)
    {
        return $this->submitReview($request, $order);
    }

    public function reuploadProof(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Bukti pembayaran hanya dapat diubah saat pesanan masih berstatus Pending.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($order->payment_proof && Storage::disk('public')->exists($order->payment_proof)) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment_proofs', 'public');
        $order->update(['payment_proof' => $path]);

        return back()->with('success', 'Bukti pembayaran untuk ' . $order->invoice_number . ' berhasil diperbarui!');
    }

    public function printInvoice(Order $order)
    {
        if ($order->user_id !== Auth::id() && !in_array(Auth::user()->role, ['admin', 'owner'])) {
            abort(403);
        }

        $order->load(['user', 'items.product']);
        return view('shop.invoice_pdf', compact('order'));
    }

    public function getSnapToken(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return response()->json(['error' => 'Pesanan ini sudah diproses atau dibatalkan.'], 400);
        }

        $serverKey = env('MIDTRANS_SERVER_KEY');
        $isProduction = filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);
        $snapUrl = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $midtransOrderId = $order->invoice_number . '-' . time();

        $payload = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => (int) round($order->total_price),
            ],
            'customer_details' => [
                'first_name' => $order->user->name ?? 'Pelanggan',
                'email' => $order->user->email ?? 'customer@nambelakids.com',
                'phone' => $order->user->phone ?? '081200000000',
            ],
        ];

        try {
            $response = Http::withoutVerifying() // Lewati pengecekan SSL lokal XAMPP Windows
                ->timeout(30)
                ->retry(2, 500)
                ->withBasicAuth($serverKey, '')
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->post($snapUrl, $payload);

            if ($response->successful() && isset($response->json()['token'])) {
                return response()->json([
                    'snap_token' => $response->json()['token'],
                ]);
            }

            return response()->json([
                'error' => $response->json()['error_messages'][0] ?? ('HTTP ' . $response->status() . ': ' . $response->body()),
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function midtransSuccess(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status === 'pending') {
            $order->update([
                'status' => 'processing',
                'payment_method' => 'ewallet',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran QRIS/Midtrans berhasil dikonfirmasi!',
        ]);
    }
}