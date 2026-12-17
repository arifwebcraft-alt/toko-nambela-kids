<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $comments = [
            5 => [
                'Bahannya adem dan jahitannya rapi banget, anak saya suka sekali!',
                'Pengiriman cepat sampai Tanjung Tiram, ukuran pas sesuai deskripsi.',
                'Kualitas kain bagus, tidak luntur saat dicuci. Bakal langganan di Toko Nambela Kids.',
                'Seller ramah, packing aman, barang sampai dengan selamat dan sesuai foto.',
                'Harga terjangkau tapi kualitasnya mantap, recommended!',
            ],
            4 => [
                'Barang bagus dan nyaman dipakai, pengiriman standar sesuai estimasi.',
                'Ukuran sedikit longgar tapi masih oke banget dipakai, bahan lembut.',
                'Sesuai pesanan, warna cerah dan kainnya cukup tebal.',
            ],
        ];

        // Ambil semua pesanan yang berstatus completed
        $completedOrders = Order::with('items')->where('status', 'completed')->get();

        foreach ($completedOrders as $order) {
            foreach ($order->items as $item) {
                // Beri rating mayoritas bintang 5 (80%) dan bintang 4 (20%)
                $rating = rand(1, 10) <= 8 ? 5 : 4;
                $pool = $comments[$rating];
                $selectedComment = $pool[array_rand($pool)];

                Review::updateOrCreate(
                    [
                        'user_id' => $order->user_id,
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                    ],
                    [
                        'rating' => $rating,
                        'comment' => $selectedComment,
                        'created_at' => $order->updated_at->addDays(rand(1, 3)),
                        'updated_at' => $order->updated_at->addDays(rand(1, 3)),
                    ]
                );
            }
        }
    }
}