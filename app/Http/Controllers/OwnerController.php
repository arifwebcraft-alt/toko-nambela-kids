<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OwnerController extends Controller
{
    private function getFinancialData(Request $request)
    {
        $startDate =$request->input('start_date');
        $endDate   =$request->input('end_date');

        $query = Order::with(['user', 'items.product'])
            ->where('status', 'completed');

        if ($startDate) {
            $query->whereDate('created_at', '>=',$startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=',$endDate);
        }

        $completedOrders =$query->latest()->get();

        $totalRevenue      = 0;
        $totalProductSales = 0;
        $totalHpp          = 0;
        $totalDiscount     = 0;
        $totalShipping     = 0;
        $totalItemsSold    = 0;
        
        foreach ($completedOrders as$order) {
            $totalRevenue  +=$order->total_price;
            $totalDiscount +=$order->discount_amount ?? 0;
            $totalShipping +=$order->shipping_cost ?? 0;

            foreach ($order->items as$item) {
                $qty        =$item->quantity;
                $sellPrice  =$item->price;
                $costPrice  =$item->product->cost_price ?? 0;

                $totalItemsSold    +=$qty;
                $totalProductSales += ($sellPrice * $qty);$totalHpp          += ($costPrice * $qty);
            }
        }

        // Laba Bersih = (Penjualan Produk - Diskon) - Total Harga Modal (HPP)
        $netProfit = ($totalProductSales - $totalDiscount) -$totalHpp;

        // Produk terlaris dari pesanan selesai
        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(quantity * price) as total_omzet'))
            ->whereHas('order', function ($q) use ($startDate, $endDate) {$q->where('status', 'completed');
                if ($startDate) $q->whereDate('created_at', '>=',$startDate);
                if ($endDate)   $q->whereDate('created_at', '<=',$endDate);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        return [
            'orders'            => $completedOrders,
            'startDate'         => $startDate,
            'endDate'           => $endDate,
            'totalOrders'       => $completedOrders->count(),
            'totalItemsSold'    => $totalItemsSold,
            'totalRevenue'      => $totalRevenue,
            'totalProductSales' => $totalProductSales,
            'totalHpp'          => $totalHpp,
            'totalDiscount'     => $totalDiscount,
            'totalShipping'     => $totalShipping,
            'netProfit'         => $netProfit,
            'topProducts'       => $topProducts,
            'totalCustomers'    => User::where('role', 'customer')->count(),
            'totalMembers'      => User::where('role', 'customer')->where('is_member', true)->count(),
        ];
    }

    public function index(Request $request)
    {
        $data = $this->getFinancialData($request);
        return view('owner.dashboard', $data);
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getFinancialData($request);
        return view('owner.report_pdf', $data);
    }
}