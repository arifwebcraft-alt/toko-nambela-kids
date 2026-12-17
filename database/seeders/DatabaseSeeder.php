<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ReviewSeeder::class);
        // 1. Akun Admin
        User::create([
            'name' => 'Admin Toko Nambela Kids',
            'email' => 'admin@nambelakids.com',
            'password' => Hash::make('password123'),
            'phone' => '081260000001',
            'address' => 'Jl. Merdeka No. 15, Kec. Tanjung Tiram, Kab. Batu Bara',
            'role' => 'admin',
        ]);

        // 2. Akun Pemilik Toko (Owner)
        User::create([
            'name' => 'Pemilik Toko Nambela Kids',
            'email' => 'owner@nambelakids.com',
            'password' => Hash::make('password123'),
            'phone' => '081370001111',
            'address' => 'Jl. Merdeka No. 15, Kec. Tanjung Tiram, Kab. Batu Bara',
            'role' => 'owner',
        ]);

        // 3. Data 15 Akun Pelanggan (2 Akun Demo Utama + 13 Pelanggan Tambahan)
        $customersData = [
            ['name' => 'Budi Santoso', 'email' => 'customer@gmail.com', 'phone' => '082160000002', 'address' => 'Jl. Sudirman No. 8, Kec. Lima Puluh, Kabupaten Batu Bara, Prov. Sumatera Utara', 'is_member' => false, 'luar_pulau' => false],
            ['name' => 'Siti Aminah (Member)', 'email' => 'member@gmail.com', 'phone' => '085261112222', 'address' => 'Jl. Imam Bonjol No. 21, Kec. Kota Kisaran Timur, Kabupaten Asahan, Prov. Sumatera Utara', 'is_member' => true, 'luar_pulau' => false],
            ['name' => 'Rina Marlina', 'email' => 'rina.marlina@gmail.com', 'phone' => '081362110003', 'address' => 'Jl. Pelabuhan No. 4, Kec. Tanjung Tiram, Kabupaten Batu Bara, Prov. Sumatera Utara', 'is_member' => true, 'luar_pulau' => false],
            ['name' => 'Hendra Gunawan', 'email' => 'hendra.g@gmail.com', 'phone' => '082274110004', 'address' => 'Jl. Access Road Inalum, Kec. Sei Suka, Kabupaten Batu Bara, Prov. Sumatera Utara', 'is_member' => false, 'luar_pulau' => false],
            ['name' => 'Nurul Hidayah', 'email' => 'nurul.hidayah@gmail.com', 'phone' => '085370110005', 'address' => 'Dusun III Bogak, Kec. Tanjung Tiram, Kabupaten Batu Bara, Prov. Sumatera Utara', 'is_member' => true, 'luar_pulau' => false],
            ['name' => 'Fajar Pratama', 'email' => 'fajar.pratama@gmail.com', 'phone' => '081265110006', 'address' => 'Jl. Sisingamangaraja No. 45, Kec. Medan Amplas, Kota Medan, Prov. Sumatera Utara', 'is_member' => true, 'luar_pulau' => false],
            ['name' => 'Dewi Sartika', 'email' => 'dewi.sartika@gmail.com', 'phone' => '082168110007', 'address' => 'Jl. Besar Talawi No. 19, Kec. Talawi, Kabupaten Batu Bara, Prov. Sumatera Utara', 'is_member' => false, 'luar_pulau' => false],
            ['name' => 'Rizky Ananda', 'email' => 'rizky.ananda@gmail.com', 'phone' => '081375110008', 'address' => 'Jl. Lintas Sumatera, Kec. Air Putih, Kabupaten Batu Bara, Prov. Sumatera Utara', 'is_member' => true, 'luar_pulau' => false],
            ['name' => 'Maya Sari', 'email' => 'maya.sari@gmail.com', 'phone' => '085269110009', 'address' => 'Jl. Jenderal Sudirman, Kec. Datuk Bandar, Kota Tanjungbalai, Prov. Sumatera Utara', 'is_member' => false, 'luar_pulau' => false],
            ['name' => 'Andi Saputra', 'email' => 'andi.saputra@gmail.com', 'phone' => '082277110010', 'address' => 'Jl. Pagurawan No. 11, Kec. Medang Deras, Kabupaten Batu Bara, Prov. Sumatera Utara', 'is_member' => false, 'luar_pulau' => false],
            ['name' => 'Putri Rahmadani', 'email' => 'putri.rahma@gmail.com', 'phone' => '081280110011', 'address' => 'Jl. Tebet Raya No. 10, Kec. Tebet, Jakarta Selatan, Prov. DKI Jakarta', 'is_member' => true, 'luar_pulau' => true],
            ['name' => 'Dedi Kurniawan', 'email' => 'dedi.kurniawan@gmail.com', 'phone' => '085361110012', 'address' => 'Jl. Sei Balai No. 7, Kec. Sei Balai, Kabupaten Batu Bara, Prov. Sumatera Utara', 'is_member' => false, 'luar_pulau' => false],
            ['name' => 'Fitriani Lubis', 'email' => 'fitriani.lubis@gmail.com', 'phone' => '082163110013', 'address' => 'Jl. Setia Budi No. 88, Kec. Medan Sunggal, Kota Medan, Prov. Sumatera Utara', 'is_member' => true, 'luar_pulau' => false],
            ['name' => 'Ahmad Fauzi', 'email' => 'ahmad.fauzi@gmail.com', 'phone' => '081360110014', 'address' => 'Jl. Dago No. 32, Kec. Coblong, Kota Bandung, Prov. Jawa Barat', 'is_member' => false, 'luar_pulau' => true],
            ['name' => 'Laila Majnun', 'email' => 'laila.majnun@gmail.com', 'phone' => '085270110015', 'address' => 'Jl. Merdeka Simpang Dolok, Kec. Datuk Lima Puluh, Kabupaten Batu Bara, Prov. Sumatera Utara', 'is_member' => false, 'luar_pulau' => false],
        ];

        $customers = [];
        foreach ($customersData as $cust) {
            $customers[] = [
                'model' => User::create([
                    'name' => $cust['name'],
                    'email' => $cust['email'],
                    'password' => Hash::make('password123'),
                    'phone' => $cust['phone'],
                    'address' => $cust['address'],
                    'role' => 'customer',
                    'is_member' => $cust['is_member'],
                ]),
                'luar_pulau' => $cust['luar_pulau'],
            ];
        }

        // Ambil foto yang tersedia di folder storage/app/public/products/ agar otomatis tampil tanpa kotak kosong
        $availableStorageImages = glob(storage_path('app/public/products/*.*')) ?: [];
        $fallbackStorageImage = !empty($availableStorageImages)
            ? 'products/' . basename($availableStorageImages[0])
            : null;

        // 4. Data 10 Kategori & Produk (Memakai foto bawaan yang sudah ada + Stok 50 pcs semua)
        $catalog = [
            [
                'category' => 'Setelan Anak Harian',
                'name' => 'Setelan Baju & Celana Anak Harian',
                'cost_price' => 23000,
                'price' => 35000,
                'stock' => 50,
                'sizes' => 'S, M, L, XL',
                'desc' => 'Setelan kaos dan celana harian anak bahan katun adem menyerap keringat.',
                'images' => ['setelan-1-1.jpg', 'setelan-1-2.jpg', 'setelan-1-3.jpg'],
            ],
            [
                'category' => 'Atasan & Kemeja Anak',
                'name' => 'Kemeja Casual Anak Motif Lucu',
                'cost_price' => 45000,
                'price' => 65000,
                'stock' => 50,
                'sizes' => 'S, M, L, XL',
                'desc' => 'Kemeja anak bahan katun oxford lembut, cocok untuk acara santai maupun pesta.',
                'images' => ['atasan-1-1.jpg', 'atasan-1-2.jpg', 'atasan-1-3.jpg'],
            ],
            [
                'category' => 'Bawahan & Celana Anak',
                'name' => 'Celana Panjang & Jogger Anak',
                'cost_price' => 28000,
                'price' => 42000,
                'stock' => 50,
                'sizes' => 'S, M, L, XL',
                'desc' => 'Celana anak pinggang karet elastis yang nyaman dan tidak mudah melar.',
                'images' => ['bawahan-1-1.jpg', 'bawahan-1-2.jpg', null],
            ],
            [
                'category' => 'Dress & Gaun Anak',
                'name' => 'Dress Pesta & Santai Anak Perempuan',
                'cost_price' => 50000,
                'price' => 75000,
                'stock' => 50,
                'sizes' => 'S, M, L, XL',
                'desc' => 'Gaun cantik anak perempuan dengan kombinasi kain lembut dan motif menawan.',
                'images' => ['dress-1-1.jpg', 'dress-1-2.jpg', 'dress-1-3.jpg'],
            ],
            [
                'category' => 'Pakaian Bayi (0-2 Tahun)',
                'name' => 'Jumper & Setelan Bayi Lembut',
                'cost_price' => 22000,
                'price' => 35000,
                'stock' => 50,
                'sizes' => 'S, M, L',
                'desc' => 'Pakaian khusus bayi usia 0-2 tahun dengan bahan hypoallergenic aman untuk kulit sensitif.',
                'images' => ['bayi-1-1.jpg', 'bayi-1-2.jpg', 'bayi-1-3.jpg'],
            ],
            [
                'category' => 'Baju Muslim & Jilbab Anak',
                'name' => 'Setelan Gamis & Hijab Instan Anak',
                'cost_price' => 55000,
                'price' => 80000,
                'stock' => 50,
                'sizes' => 'S, M, L, XL',
                'desc' => 'Busana muslim anak perempuan lengkap dengan jilbab instan syari yang adem.',
                'images' => ['muslim-1-1.jpg', 'muslim-1-2.jpg', 'muslim-1-3.jpg'],
            ],
            [
                'category' => 'Piyama & Baju Tidur',
                'name' => 'Piyama Tidur Anak Lengan Panjang',
                'cost_price' => 25000,
                'price' => 38000,
                'stock' => 50,
                'sizes' => 'S, M, L, XL',
                'desc' => 'Baju tidur anak bahan kaos lembut agar tidur si kecil lebih nyenyak.',
                'images' => ['piyama-1-1.jpg', 'piyama-1-2.jpg', null],
            ],
            [
                'category' => 'Jaket & Sweater Anak',
                'name' => 'Jaket Hoodie & Sweater Hangat Anak',
                'cost_price' => 48000,
                'price' => 70000,
                'stock' => 50,
                'sizes' => 'M, L, XL',
                'desc' => 'Jaket anak bahan fleece lembut untuk melindungi anak saat cuaca dingin atau bepergian.',
                'images' => ['jaket-1-1.jpg', 'jaket-1-2.jpg', null],
            ],
            [
                'category' => 'Sepatu & Sandal Anak',
                'name' => 'Sepatu Sneakers & Sandal Karakter Anak',
                'cost_price' => 40000,
                'price' => 60000,
                'stock' => 50,
                'sizes' => 'S, M, L, XL',
                'desc' => 'Alas kaki anak ringan dengan sol anti-slip yang aman untuk anak aktif.',
                'images' => ['sepatu-1-1.jpg', 'sepatu-1-2.jpg', null],
            ],
            [
                'category' => 'Tas & Aksesoris Anak',
                'name' => 'Tas Ransel Sekolah & Topi Anak',
                'cost_price' => 30000,
                'price' => 45000,
                'stock' => 50,
                'sizes' => 'All Size',
                'desc' => 'Tas ransel anak TK/SD dengan desain ceria dan bahan tahan percikan air.',
                'images' => ['tas-1-1.jpg', 'tas-1-2.jpg', null],
            ],
        ];

        $products = [];
        foreach ($catalog as $idx => $item) {
            $category = Category::create([
                'name' => $item['category'],
                'slug' => Str::slug($item['category']),
            ]);

            // Jika file spesifik ada di storage pakai itu; jika tidak, ambil bergiliran dari file yang tersedia di storage
            $autoPicked = !empty($availableStorageImages)
                ? 'products/' . basename($availableStorageImages[$idx % count($availableStorageImages)])
                : $fallbackStorageImage;

            $img1 = file_exists(storage_path('app/public/products/' . $item['images'][0]))
                ? 'products/' . $item['images'][0]
                : $autoPicked;
            $img2 = ($item['images'][1] && file_exists(storage_path('app/public/products/' . $item['images'][1])))
                ? 'products/' . $item['images'][1]
                : null;
            $img3 = ($item['images'][2] && file_exists(storage_path('app/public/products/' . $item['images'][2])))
                ? 'products/' . $item['images'][2]
                : null;

            $products[] = Product::create([
                'category_id' => $category->id,
                'name' => $item['name'],
                'slug' => Str::slug($item['name']) . '-' . Str::random(4),
                'description' => $item['desc'],
                'cost_price' => $item['cost_price'],
                'price' => $item['price'],
                'stock' => 50, // Stok tiap produk 50 pcs sesuai revisi dosen
                'sizes' => $item['sizes'],
                'image' => $img1,
                'image_2' => $img2,
                'image_3' => $img3,
            ]);
        }

        // 5. Generate 50 Transaksi Realistis (Tersebar 6 Bulan Terakhir + Pelanggan Pasif > 30 Hari)
        $couriers = ['lokal', 'reguler', 'express', 'kargo'];
        $paymentMethods = ['transfer', 'ewallet', 'cod'];
        $sizes = ['S', 'M', 'L', 'XL'];

        for ($i = 1; $i <= 50; $i++) {
            if ($i <= 18) {
                $custEntry = $customers[($i % 7) + 8]; // Pelanggan pasif (> 35 hari tidak belanja)
                $daysAgo = rand(35, 150);
            } else {
                $custEntry = $customers[$i % 8]; // Pelanggan aktif (< 30 hari)
                $daysAgo = rand(0, 28);
            }

            $user = $custEntry['model'];
            $isLuarPulau = $custEntry['luar_pulau'];
            $orderDate = Carbon::now()->subDays($daysAgo)->subHours(rand(1, 20));

            $pickedProducts = collect($products)->random(rand(1, 2));
            $baseSubtotal = 0;
            $orderItemsPayload = [];

            foreach ($pickedProducts as $prod) {
                $qty = rand(1, 2);
                $unitPrice = $isLuarPulau ? round($prod->price * 1.10) : $prod->price;
                $baseSubtotal += ($unitPrice * $qty);

                $orderItemsPayload[] = [
                    'product_id' => $prod->id,
                    'size' => $sizes[array_rand($sizes)],
                    'quantity' => $qty,
                    'price' => $unitPrice,
                ];
            }

            $discountPercent = $user->is_member ? 15 : 0;
            $discountAmount = round($baseSubtotal * ($discountPercent / 100));

            $courier = $isLuarPulau ? ($i % 2 === 0 ? 'reguler' : 'kargo') : $couriers[$i % 4];
            if ($isLuarPulau) {
                $shippingCost = $courier === 'express' ? 65000 : ($courier === 'kargo' ? 32000 : 45000);
            } else {
                $shippingCost = match ($courier) {
                    'lokal' => 8000,
                    'express' => 28000,
                    'kargo' => 12000,
                    default => 15000,
                };
            }

            $grandTotal = ($baseSubtotal - $discountAmount) + $shippingCost;

            if ($i === 50) {
                $status = 'pending';
            } elseif ($i === 49) {
                $status = 'processing';
            } elseif ($i === 48) {
                $status = 'shipped';
            } else {
                $status = 'completed';
            }

            $order = Order::create([
                'user_id' => $user->id,
                'invoice_number' => 'INV-' . $orderDate->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'total_price' => $grandTotal,
                'shipping_address' => '[Kurir ' . strtoupper($courier) . '] ' . $user->address,
                'region' => $isLuarPulau ? 'luar_pulau' : 'dalam_pulau',
                'shipping_cost' => $shippingCost,
                'discount_amount' => $discountAmount,
                'payment_method' => $paymentMethods[$i % 3],
                'payment_proof' => null,
                'status' => $status,
                'created_at' => $orderDate,
                'updated_at' => $orderDate,
            ]);

            foreach ($orderItemsPayload as $itemData) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $itemData['product_id'],
                    'size' => $itemData['size'],
                    'quantity' => $itemData['quantity'],
                    'price' => $itemData['price'],
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);
            }
        }
    }
}