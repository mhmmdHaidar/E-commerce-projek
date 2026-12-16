<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        // 1. Users (Admin + 2 Customers)
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Admin Sora Style',
            'email' => 'admin@sorastyle.com',
            'mobile' => '081234567890',
            'email_verified_at' => $now,
            'password' => Hash::make('password'),
            'address_id' => null,
            'avatar' => 'uploads/avatars/1751229462_admin.jpg',
            'utype' => 'ADM',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $budiId = DB::table('users')->insertGetId([
            'name' => 'Budi Santoso',
            'email' => 'user@sorastyle.com',
            'mobile' => '081298765432',
            'email_verified_at' => $now,
            'password' => Hash::make('password'),
            'address_id' => null,
            'avatar' => 'uploads/avatars/1751227921_igor-rand-Y5AvIS752zU-unsplash.jpg',
            'utype' => 'USR',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $sitiId = DB::table('users')->insertGetId([
            'name' => 'Siti Rahmawati',
            'email' => 'siti@sorastyle.com',
            'mobile' => '085612345678',
            'email_verified_at' => $now,
            'password' => Hash::make('password'),
            'address_id' => null,
            'avatar' => 'uploads/avatars/default.png',
            'utype' => 'USR',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2. Addresses
        $budiAddressId = DB::table('addresses')->insertGetId([
            'user_id' => $budiId,
            'name' => 'Budi Santoso',
            'phone' => '081298765432',
            'locality' => 'Kebayoran Baru',
            'address' => 'Jl. Jenderal Sudirman No. 45',
            'city' => 'Jakarta Selatan',
            'state' => 'DKI Jakarta',
            'country' => 'Indonesia',
            'landmark' => 'Dekat Stasiun MRT Senayan',
            'zip' => '12190',
            'type' => 'home',
            'isdefault' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $sitiAddressId = DB::table('addresses')->insertGetId([
            'user_id' => $sitiId,
            'name' => 'Siti Rahmawati',
            'phone' => '085612345678',
            'locality' => 'Coblong',
            'address' => 'Jl. Ir. H. Juanda (Dago) No. 88',
            'city' => 'Bandung',
            'state' => 'Jawa Barat',
            'country' => 'Indonesia',
            'landmark' => 'Sebelah Cafe Dago',
            'zip' => '40135',
            'type' => 'home',
            'isdefault' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('users')->where('id', $budiId)->update(['address_id' => $budiAddressId]);
        DB::table('users')->where('id', $sitiId)->update(['address_id' => $sitiAddressId]);

        // 3. Brands
        $brandIds = [];
        $brands = [
            'Gucci' => ['slug' => 'gucci', 'image' => '1750592931.png'],
            'Chanel' => ['slug' => 'chanel', 'image' => '1750592958.png'],
            'Peak Deals' => ['slug' => 'peak-deals', 'image' => '1750519147.png'],
            'Beauty Fashion' => ['slug' => 'beauty-fashion', 'image' => '1750592915.jpg'],
            'Urban Streetwear' => ['slug' => 'urban-streetwear', 'image' => '1750358218.jpg'],
        ];

        foreach ($brands as $name => $data) {
            $brandIds[$name] = DB::table('brands')->insertGetId([
                'name' => $name,
                'slug' => $data['slug'],
                'image' => $data['image'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 4. Categories
        $categoryIds = [];
        $categories = [
            'Knitwear & Vest' => ['slug' => 'knitwear-vest', 'image' => '1750519230.png'],
            'Cardigan & Hoodie' => ['slug' => 'cardigan-hoodie', 'image' => '1750593043.png'],
            'Jogger & Celana Santai' => ['slug' => 'jogger-celana-santai', 'image' => '1750593003.png'],
            'Jaket & Puffer' => ['slug' => 'jaket-puffer', 'image' => '1750593030.png'],
            'Jeans & Denim' => ['slug' => 'jeans-denim', 'image' => '1750593020.png'],
            'Kemeja' => ['slug' => 'kemeja', 'image' => '1750519290.png'],
            'Sepatu & Boots' => ['slug' => 'sepatu-boots', 'image' => '1750519266.png'],
            'Dress Wanita' => ['slug' => 'dress-wanita', 'image' => '1750420003.png'],
        ];

        foreach ($categories as $name => $data) {
            $categoryIds[$name] = DB::table('categories')->insertGetId([
                'name' => $name,
                'slug' => $data['slug'],
                'image' => $data['image'],
                'parent_id' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 5. Products
        $products = [
            [
                'name' => 'Jaket Puffer Merah Unisex',
                'slug' => 'jaket-puffer-merah-unisex',
                'short_description' => 'Jaket puffer hangat dan ringan dengan warna merah cerah yang stylish.',
                'description' => 'Jaket puffer unisex berbahan parasut premium tahan angin dengan lapisan isolasi lembut. Nyaman dipakai untuk cuaca dingin, traveling, maupun gaya streetwear sehari-hari.',
                'regular_price' => 650000,
                'sale_price' => 499000,
                'SKU' => 'SR-001',
                'stock_status' => 'instock',
                'featured' => 1,
                'quantity' => 25,
                'image' => '1750519675.jpg',
                'images' => '1750519675-1.jpg,1750519675-2.jpg,1750519675-3.jpg',
                'category' => 'Jaket & Puffer',
                'brand' => 'Urban Streetwear',
            ],
            [
                'name' => 'Cardigan Rajut Oversize Abu-Abu',
                'slug' => 'cardigan-rajut-oversize-abu-abu',
                'short_description' => 'Cardigan rajut lembut bergaya kasual minimalis untuk tampilan santai.',
                'description' => 'Cardigan rajut oversize berbahan benang katun wol halus yang jatuh dan adem di kulit. Mudah dipadukan dengan kaos putih maupun dress.',
                'regular_price' => 420000,
                'sale_price' => 349000,
                'SKU' => 'SR-002',
                'stock_status' => 'instock',
                'featured' => 1,
                'quantity' => 30,
                'image' => '1750364217.jpg',
                'images' => '1750364217-1.jpg,1750364217-2.jpg',
                'category' => 'Cardigan & Hoodie',
                'brand' => 'Beauty Fashion',
            ],
            [
                'name' => 'Kaos Colorblock Navy Peach',
                'slug' => 'kaos-colorblock-navy-peach',
                'short_description' => 'Kaos katun combed 24s dengan desain colorblock modern.',
                'description' => 'Kaos kasual pria berbahan 100% katun combed yang menyerap keringat dengan kombinasi warna navy, putih, dan peach yang segar.',
                'regular_price' => 220000,
                'sale_price' => 175000,
                'SKU' => 'SR-003',
                'stock_status' => 'instock',
                'featured' => 1,
                'quantity' => 45,
                'image' => '1750364286.jpg',
                'images' => '1750364286-1.jpg,1750364286-2.jpg',
                'category' => 'Kemeja',
                'brand' => 'Peak Deals',
            ],
            [
                'name' => 'Dress Cut-Out Hitam Elegan',
                'slug' => 'dress-cut-out-hitam-elegan',
                'short_description' => 'Dress hitam modern dengan aksen cut-out pinggang yang anggun.',
                'description' => 'Dress midi berwarna hitam klasik dengan detail bahu tegas dan aksen cut-out di bagian pinggang. Cocok untuk acara formal maupun pesta malam.',
                'regular_price' => 780000,
                'sale_price' => 625000,
                'SKU' => 'SR-004',
                'stock_status' => 'instock',
                'featured' => 1,
                'quantity' => 18,
                'image' => '1750364363.jpg',
                'images' => '1750364363-1.jpg,1750364363-2.jpg',
                'category' => 'Dress Wanita',
                'brand' => 'Chanel',
            ],
            [
                'name' => 'Jaket Anorak Half-Zip Kuning Mustard',
                'slug' => 'jaket-anorak-half-zip-kuning-mustard',
                'short_description' => 'Jaket anorak half-zip dengan saku depan luas dan warna mustard mencolok.',
                'description' => 'Jaket anorak outdoor dan streetwear dengan resleting setengah dada, tudung pelindung, serta bahan tahan cipratan air.',
                'regular_price' => 590000,
                'sale_price' => 459000,
                'SKU' => 'SR-005',
                'stock_status' => 'instock',
                'featured' => 1,
                'quantity' => 20,
                'image' => '1750364476.jpg',
                'images' => '1750364476-1.jpg,1750364476-2.jpg',
                'category' => 'Jaket & Puffer',
                'brand' => 'Peak Deals',
            ],
            [
                'name' => 'Dress Chiffon Hitam Ruffle',
                'slug' => 'dress-chiffon-hitam-ruffle',
                'short_description' => 'Dress chiffon ringan beraksen ruffle yang feminin dan flowy.',
                'description' => 'Dress berbahan chiffon premium dengan furing lembut dan detail ruffle pada bagian bahu serta rok yang mengembang indah saat bergerak.',
                'regular_price' => 540000,
                'sale_price' => 429000,
                'SKU' => 'SR-006',
                'stock_status' => 'instock',
                'featured' => 1,
                'quantity' => 22,
                'image' => '1750439039.jpg',
                'images' => '1750439039-1.jpg',
                'category' => 'Dress Wanita',
                'brand' => 'Beauty Fashion',
            ],
            [
                'name' => 'Sweater Crewneck Navy Klasik',
                'slug' => 'sweater-crewneck-navy-klasik',
                'short_description' => 'Sweater crewneck fleece lembut warna navy untuk gaya kasual harian.',
                'description' => 'Sweater crewneck berbahan baby terry fleece yang hangat namun tetap ringan. Potongan relaxed fit yang rapi untuk dipakai ke kantor kasual atau hangout.',
                'regular_price' => 480000,
                'sale_price' => 385000,
                'SKU' => 'SR-007',
                'stock_status' => 'instock',
                'featured' => 1,
                'quantity' => 35,
                'image' => '1750519360.jpg',
                'images' => '1750519360-1.jpg',
                'category' => 'Knitwear & Vest',
                'brand' => 'Gucci',
            ],
            [
                'name' => 'Hoodie Pullover The Beatles Hitam',
                'slug' => 'hoodie-pullover-the-beatles-hitam',
                'short_description' => 'Hoodie pullover hitam bergrafis ikonik dengan bahan fleece tebal.',
                'description' => 'Hoodie pullover berwarna hitam pekat dengan sablon berkualitas tinggi yang tahan cuci, dilengkapi kantong kanguru dan tali serut.',
                'regular_price' => 450000,
                'sale_price' => 359000,
                'SKU' => 'SR-008',
                'stock_status' => 'instock',
                'featured' => 1,
                'quantity' => 28,
                'image' => '1750519435.jpg',
                'images' => '1750519435-1.jpg',
                'category' => 'Cardigan & Hoodie',
                'brand' => 'Urban Streetwear',
            ],
            [
                'name' => 'Cardigan Rajut Shawl Collar Hijau Olive',
                'slug' => 'cardigan-rajut-shawl-collar-hijau-olive',
                'short_description' => 'Cardigan rajut tebal berkerah shawl dengan kancing kayu klasik.',
                'description' => 'Cardigan rajut cable-knit berwarna hijau olive dengan kerah shawl collar yang elegan. Cocok dipadukan dengan kemeja untuk tampilan smart casual.',
                'regular_price' => 690000,
                'sale_price' => 549000,
                'SKU' => 'SR-009',
                'stock_status' => 'instock',
                'featured' => 0,
                'quantity' => 15,
                'image' => '1750519741.jpg',
                'images' => '1750519741-1.jpg',
                'category' => 'Knitwear & Vest',
                'brand' => 'Gucci',
            ],
            [
                'name' => 'Jaket Zip Hoodie Abu-Abu Casual',
                'slug' => 'jaket-zip-hoodie-abu-abu-casual',
                'short_description' => 'Zip hoodie abu-abu melange yang praktis dan nyaman sepanjang hari.',
                'description' => 'Jaket hoodie resleting penuh berbahan katun fleece abu-abu muda. Ringan, mudah dilapis dengan kaos favorit Anda, dan tahan lama.',
                'regular_price' => 380000,
                'sale_price' => 299000,
                'SKU' => 'SR-010',
                'stock_status' => 'instock',
                'featured' => 0,
                'quantity' => 40,
                'image' => '1750593079.jpg',
                'images' => '1750593079-1.jpg',
                'category' => 'Cardigan & Hoodie',
                'brand' => 'Peak Deals',
            ],
            [
                'name' => 'Jaket Puffer Quilted Merah Ringan',
                'slug' => 'jaket-puffer-quilted-merah-ringan',
                'short_description' => 'Jaket puffer quilted ultra-ringan dengan tudung dan saku resleting.',
                'description' => 'Jaket puffer model quilted warna merah menyala yang mudah dilipat dan dibawa bepergian. Memberikan kehangatan maksimal tanpa terasa berat.',
                'regular_price' => 620000,
                'sale_price' => null,
                'SKU' => 'SR-011',
                'stock_status' => 'instock',
                'featured' => 0,
                'quantity' => 20,
                'image' => '1750593130.jpg',
                'images' => '1750593130-1.jpg,1750593130-2.jpg,1750593130-3.jpg',
                'category' => 'Jaket & Puffer',
                'brand' => 'Urban Streetwear',
            ],
            [
                'name' => 'Kaos Kasual Tri-Tone Urban',
                'slug' => 'kaos-kasual-tri-tone-urban',
                'short_description' => 'Kaos lengan pendek potongan regular fit dengan panel tiga warna.',
                'description' => 'Kaos kasual harian berbahan katun lembut dengan jahitan rapi dan kombinasi warna navy, putih, dan peach yang mudah dipadupadankan.',
                'regular_price' => 240000,
                'sale_price' => null,
                'SKU' => 'SR-012',
                'stock_status' => 'instock',
                'featured' => 0,
                'quantity' => 50,
                'image' => '1750593171.jpg',
                'images' => '1750593171-1.jpg',
                'category' => 'Kemeja',
                'brand' => 'Chanel',
            ],
        ];

        $productIds = [];
        foreach ($products as $item) {
            $productIds[$item['SKU']] = DB::table('products')->insertGetId([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'short_description' => $item['short_description'],
                'description' => $item['description'],
                'regular_price' => $item['regular_price'],
                'sale_price' => $item['sale_price'],
                'SKU' => $item['SKU'],
                'stock_status' => $item['stock_status'],
                'featured' => $item['featured'],
                'quantity' => $item['quantity'],
                'image' => $item['image'],
                'images' => $item['images'],
                'category_id' => $categoryIds[$item['category']],
                'brand_id' => $brandIds[$item['brand']],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 6. Slides
        DB::table('slides')->insert([
            [
                'tagline' => 'NEW COLLECTION',
                'title' => 'Koleksi Musim Terbaru',
                'subtitle' => 'Sora Style',
                'link' => '/shop',
                'image' => '1750756534.png',
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'tagline' => 'BEST SELLER',
                'title' => 'Gaya Kasual Elegan',
                'subtitle' => 'Diskon Spesial',
                'link' => '/shop',
                'image' => '1750757885.png',
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 7. Coupons
        DB::table('coupons')->insert([
            [
                'code' => 'SORA10',
                'type' => 'percent',
                'value' => 10,
                'cart_value' => 200000,
                'expiry_date' => now()->addMonths(6)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'HEMAT50K',
                'type' => 'fixed',
                'value' => 50000,
                'cart_value' => 350000,
                'expiry_date' => now()->addMonths(6)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 8. Bank Accounts
        $bcaId = DB::table('bank_accounts')->insertGetId([
            'BANK' => 'BCA',
            'rekening' => '1234567890',
            'nama' => 'Sora Style Official',
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('bank_accounts')->insert([
            [
                'BANK' => 'Mandiri',
                'rekening' => '1300098765432',
                'nama' => 'Sora Style Official',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'BANK' => 'BRI',
                'rekening' => '001234567890123',
                'nama' => 'Sora Style Official',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 9. Sample Orders, Order Items, and Transactions
        $order1Time = now()->subDays(14);
        $order1Id = DB::table('orders')->insertGetId([
            'user_id' => $budiId,
            'subtotal' => 674000,
            'discount' => 0,
            'tax' => 67400,
            'total' => 741400,
            'name' => 'Budi Santoso',
            'phone' => '081298765432',
            'locality' => 'Kebayoran Baru',
            'address' => 'Jl. Jenderal Sudirman No. 45',
            'city' => 'Jakarta Selatan',
            'state' => 'DKI Jakarta',
            'country' => 'Indonesia',
            'landmark' => 'Dekat Stasiun MRT Senayan',
            'zip' => '12190',
            'type' => 'home',
            'status' => 'delivered',
            'is_shipping_different' => 0,
            'delivered_date' => now()->subDays(10)->toDateString(),
            'canceled_date' => null,
            'created_at' => $order1Time,
            'updated_at' => $order1Time,
        ]);

        DB::table('order_items')->insert([
            [
                'product_id' => $productIds['SR-001'],
                'order_id' => $order1Id,
                'price' => 499000,
                'quantity' => 1,
                'options' => null,
                'rstatus' => 0,
                'created_at' => $order1Time,
                'updated_at' => $order1Time,
            ],
            [
                'product_id' => $productIds['SR-003'],
                'order_id' => $order1Id,
                'price' => 175000,
                'quantity' => 1,
                'options' => null,
                'rstatus' => 0,
                'created_at' => $order1Time,
                'updated_at' => $order1Time,
            ],
        ]);

        DB::table('transactions')->insert([
            'user_id' => $budiId,
            'order_id' => $order1Id,
            'mode' => 'card',
            'bank_account_id' => $bcaId,
            'status' => 'approved',
            'created_at' => $order1Time,
            'updated_at' => $order1Time,
        ]);

        $order2Time = now()->subDays(2);
        $order2Id = DB::table('orders')->insertGetId([
            'user_id' => $sitiId,
            'subtotal' => 625000,
            'discount' => 50000,
            'tax' => 57500,
            'total' => 632500,
            'name' => 'Siti Rahmawati',
            'phone' => '085612345678',
            'locality' => 'Coblong',
            'address' => 'Jl. Ir. H. Juanda (Dago) No. 88',
            'city' => 'Bandung',
            'state' => 'Jawa Barat',
            'country' => 'Indonesia',
            'landmark' => 'Sebelah Cafe Dago',
            'zip' => '40135',
            'type' => 'home',
            'status' => 'ordered',
            'is_shipping_different' => 0,
            'delivered_date' => null,
            'canceled_date' => null,
            'created_at' => $order2Time,
            'updated_at' => $order2Time,
        ]);

        DB::table('order_items')->insert([
            'product_id' => $productIds['SR-004'],
            'order_id' => $order2Id,
            'price' => 625000,
            'quantity' => 1,
            'options' => null,
            'rstatus' => 0,
            'created_at' => $order2Time,
            'updated_at' => $order2Time,
        ]);

        DB::table('transactions')->insert([
            'user_id' => $sitiId,
            'order_id' => $order2Id,
            'mode' => 'cod',
            'bank_account_id' => null,
            'status' => 'pending',
            'created_at' => $order2Time,
            'updated_at' => $order2Time,
        ]);

        $order3Time = now()->subDays(6);
        $order3Id = DB::table('orders')->insertGetId([
            'user_id' => $budiId,
            'subtotal' => 359000,
            'discount' => 0,
            'tax' => 35900,
            'total' => 394900,
            'name' => 'Budi Santoso',
            'phone' => '081298765432',
            'locality' => 'Kebayoran Baru',
            'address' => 'Jl. Jenderal Sudirman No. 45',
            'city' => 'Jakarta Selatan',
            'state' => 'DKI Jakarta',
            'country' => 'Indonesia',
            'landmark' => 'Dekat Stasiun MRT Senayan',
            'zip' => '12190',
            'type' => 'home',
            'status' => 'canceled',
            'is_shipping_different' => 0,
            'delivered_date' => null,
            'canceled_date' => now()->subDays(4)->toDateString(),
            'created_at' => $order3Time,
            'updated_at' => $order3Time,
        ]);

        DB::table('order_items')->insert([
            'product_id' => $productIds['SR-008'],
            'order_id' => $order3Id,
            'price' => 359000,
            'quantity' => 1,
            'options' => null,
            'rstatus' => 0,
            'created_at' => $order3Time,
            'updated_at' => $order3Time,
        ]);

        DB::table('transactions')->insert([
            'user_id' => $budiId,
            'order_id' => $order3Id,
            'mode' => 'cod',
            'bank_account_id' => null,
            'status' => 'declined',
            'created_at' => $order3Time,
            'updated_at' => $order3Time,
        ]);

        // 10. Contacts
        DB::table('contacts')->insert([
            [
                'name' => 'Andi Pratama',
                'email' => 'andi@example.com',
                'phone' => '081345678901',
                'comment' => 'Apakah Jaket Puffer Merah Unisex tersedia ukuran XL?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@example.com',
                'phone' => '085798765432',
                'comment' => 'Berapa estimasi pengiriman pesanan ke wilayah Bandung?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
