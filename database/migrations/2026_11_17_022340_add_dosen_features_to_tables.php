<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah role 'owner' dan status 'is_member' di tabel users
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'owner', 'customer') NOT NULL DEFAULT 'customer'");
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_member')->default(false)->after('role');
        });

        // 2. Tambah harga modal (cost_price) di tabel products untuk hitung keuntungan
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('cost_price')->default(0)->after('price');
        });

        // 3. Tambah wilayah (dalam/luar pulau), ongkir, dan nominal diskon di tabel orders
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('region', ['dalam_pulau', 'luar_pulau'])->default('dalam_pulau')->after('shipping_address');
            $table->unsignedBigInteger('shipping_cost')->default(0)->after('region');
            $table->unsignedBigInteger('discount_amount')->default(0)->after('shipping_cost');
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_member'));
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn('cost_price'));
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn(['region', 'shipping_cost', 'discount_amount']));
    }
};