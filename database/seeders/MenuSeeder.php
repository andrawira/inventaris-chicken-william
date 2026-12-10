<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['nama_menu' => 'Nasi Fried Chicken (Paha Atas)', 'kategori' => 'Paket Nasi Ayam', 'harga' => 19000, 'is_favorit' => true],
            ['nama_menu' => 'Nasi Spicy Jumbo', 'kategori' => 'Paket Nasi Ayam', 'harga' => 22000, 'is_favorit' => true],
            ['nama_menu' => 'Nasi Cheesycrumb', 'kategori' => 'Paket Nasi Ayam', 'harga' => 31000],
            ['nama_menu' => 'Nasi Chicken Karage', 'kategori' => 'Paket Nasi Ayam', 'harga' => 17000],
            ['nama_menu' => 'Nasi Lada/Daun Jeruk FC Sambal Geprek', 'kategori' => 'Paket Nasi Ayam', 'harga' => 23000, 'is_favorit' => true],
            ['nama_menu' => 'Nasi Spicy Fried Chicken', 'kategori' => 'Paket Nasi Ayam', 'harga' => 21000],
            ['nama_menu' => 'Boneless Chicken Cheese Burger', 'kategori' => 'Paket Nasi Ayam', 'harga' => 28000],
            ['nama_menu' => 'Cheese Burger', 'kategori' => 'Paket Nasi Ayam', 'harga' => 20000],
            ['nama_menu' => 'Steak Jumbo Chicken (BBQ, Mushroom, Spicy BBQ)', 'kategori' => 'Paket Nasi Ayam', 'harga' => 27000, 'is_favorit' => true],
            ['nama_menu' => 'Nasi Boneless Chicken (Paha Atas)', 'kategori' => 'Paket Nasi Ayam', 'harga' => 20000, 'is_favorit' => true],
            ['nama_menu' => 'Nasi Chicken Katsu', 'kategori' => 'Paket Nasi Ayam', 'harga' => 20000],
            ['nama_menu' => 'Nasi Chicken Cheesyblast', 'kategori' => 'Paket Nasi Ayam', 'harga' => 30000, 'is_favorit' => true],
            ['nama_menu' => 'Nasi Chicken Crumble (Free Bumbu Tabur)', 'kategori' => 'Paket Nasi Ayam', 'harga' => 23000, 'is_favorit' => true],
            ['nama_menu' => 'Nasi Dory Crispy', 'kategori' => 'Paket Nasi Ayam', 'harga' => 23000],
            ['nama_menu' => 'Nasi Spicy Boneless Chicken', 'kategori' => 'Paket Nasi Ayam', 'harga' => 23000],
            ['nama_menu' => 'Nasi Pop Crumble', 'kategori' => 'Paket Nasi Ayam', 'harga' => 21000],
            ['nama_menu' => 'Nasi Chicken Popcorn', 'kategori' => 'Paket Nasi Ayam', 'harga' => 18000],
            ['nama_menu' => 'Nasi Chicken Jumbo (Dada Fillet)', 'kategori' => 'Paket Nasi Ayam', 'harga' => 19000, 'is_favorit' => true],
            ['nama_menu' => 'Nasi Boneless Geprek', 'kategori' => 'Paket Nasi Ayam', 'harga' => 23000, 'is_favorit' => true],
            ['nama_menu' => 'Nasi Lada/Daun Jeruk Boneless Sambal Geprek', 'kategori' => 'Paket Nasi Ayam', 'harga' => 25000, 'is_favorit' => true],

            ['nama_menu' => 'Nasi Classic FC / Boneless Sambal Geprek + Bayem Crispy', 'kategori' => 'New Menu', 'harga' => 21000, 'harga_varian' => 23000, 'keterangan_varian' => 'FC / Boneless', 'is_baru' => true],
            ['nama_menu' => 'Nasi Chicken Katsu Mentai', 'kategori' => 'New Menu', 'harga' => 23000, 'is_baru' => true],
            ['nama_menu' => 'Ricebowl Katsu Mentai', 'kategori' => 'New Menu', 'harga' => 25000, 'is_baru' => true],
            ['nama_menu' => 'Ricebowl Chicken Sambal Geprek', 'kategori' => 'New Menu', 'harga' => 21000, 'is_baru' => true],

            ['nama_menu' => 'Ricebowl Chicken Gochujang', 'kategori' => 'Paket Ricebowl', 'harga' => 20000],
            ['nama_menu' => 'Ricebowl Chicken Mentai', 'kategori' => 'Paket Ricebowl', 'harga' => 20000],
            ['nama_menu' => 'Ricebowl Chicken Spicy', 'kategori' => 'Paket Ricebowl', 'harga' => 20000],
            ['nama_menu' => 'Ricebowl Pop Crumble', 'kategori' => 'Paket Ricebowl', 'harga' => 20000],

            ['nama_menu' => 'Paket Wilcof (Nasi Boneless + Kopi Susu)', 'kategori' => 'Paket Hemat', 'harga' => 29000],
            ['nama_menu' => 'Paket Scramble Egg (Nasi Boneless + Scramble Egg + Es Teh)', 'kategori' => 'Paket Hemat', 'harga' => 28000],
            ['nama_menu' => 'Paket Nasi FC / Boneless Geprek', 'kategori' => 'Paket Hemat', 'harga' => 24000, 'harga_varian' => 26000, 'keterangan_varian' => 'FC / Boneless'],
            ['nama_menu' => 'Paket Combo FC / Boneless + Es Teh', 'kategori' => 'Paket Hemat', 'harga' => 36000, 'harga_varian' => 38000, 'keterangan_varian' => 'FC / Boneless'],

            ['nama_menu' => 'Paket Berdua FC / Boneless + Es Teh 2', 'kategori' => 'Paket Bundling', 'harga' => 44000, 'harga_varian' => 46000, 'keterangan_varian' => 'FC / Boneless'],
            ['nama_menu' => 'Paket Berdua Jumbo Chicken + Es Teh 2', 'kategori' => 'Paket Bundling', 'harga' => 44000],

            ['nama_menu' => 'Potato Wedges 100g', 'kategori' => 'Snack', 'harga' => 17000],
            ['nama_menu' => 'French Fries 100g', 'kategori' => 'Snack', 'harga' => 13000],
            ['nama_menu' => 'Donat Mini (Choco / Matcha)', 'kategori' => 'Snack', 'harga' => 17000],
            ['nama_menu' => 'Dubai Chewy (Choco / Ubee)', 'kategori' => 'Snack', 'harga' => 29000],
            ['nama_menu' => 'Sourdough (Choco / Cranberry)', 'kategori' => 'Snack', 'harga' => 16000],
            ['nama_menu' => 'Fries & Pop (Free Bumbu Tabur)', 'kategori' => 'Snack', 'harga' => 26000],

            ['nama_menu' => 'Nasi Ganti Kentang', 'kategori' => 'Add-On', 'harga' => 6000],
            ['nama_menu' => 'Nasi', 'kategori' => 'Add-On', 'harga' => 6000],
            ['nama_menu' => 'Ganti Nasi Lada Daun Jeruk / Nasi Daun Jeruk', 'kategori' => 'Add-On', 'harga' => 2000],
            ['nama_menu' => 'Nasi Lada Daun Jeruk / Nasi Daun Jeruk', 'kategori' => 'Add-On', 'harga' => 8000],
            ['nama_menu' => 'Telor Crispy', 'kategori' => 'Add-On', 'harga' => 9000],
            ['nama_menu' => 'Telor Dadar / Ceplok / Scramble Egg', 'kategori' => 'Add-On', 'harga' => 7000],
            ['nama_menu' => 'French Fries + Es Teh', 'kategori' => 'Add-On', 'harga' => 15000],
            ['nama_menu' => 'Bayem Crispy', 'kategori' => 'Add-On', 'harga' => 3000],
            ['nama_menu' => 'Gageh Bundling Kopsu Aren / Matcha / Roasted Milktea', 'kategori' => 'Add-On', 'harga' => 17000],

            ['nama_menu' => 'Sauce BBQ', 'kategori' => 'Sauce', 'harga' => 2000],
            ['nama_menu' => 'Sauce Teriyaki', 'kategori' => 'Sauce', 'harga' => 2000],
            ['nama_menu' => 'Sambal Geprek', 'kategori' => 'Sauce', 'harga' => 3000],
            ['nama_menu' => 'Sauce Gochujang', 'kategori' => 'Sauce', 'harga' => 4000],
            ['nama_menu' => 'Cheese Sauce', 'kategori' => 'Sauce', 'harga' => 4000],
            ['nama_menu' => 'Mozarella', 'kategori' => 'Sauce', 'harga' => 6000],
            ['nama_menu' => 'Sauce Mushroom', 'kategori' => 'Sauce', 'harga' => 3000],
            ['nama_menu' => 'Chili Oil', 'kategori' => 'Sauce', 'harga' => 3000],
            ['nama_menu' => 'Sauce Spicy BBQ', 'kategori' => 'Sauce', 'harga' => 3000],
            ['nama_menu' => 'Sauce Korean Spicy', 'kategori' => 'Sauce', 'harga' => 4000],
            ['nama_menu' => 'Bumbu Tabur (Balado, BBQ, Jagung Bakar, Rumput Laut, Keju)', 'kategori' => 'Sauce', 'harga' => 1000],

            ['nama_menu' => 'Es Teh', 'kategori' => 'Minuman', 'harga' => 5000],
            ['nama_menu' => 'Lemon Tea', 'kategori' => 'Minuman', 'harga' => 8000],
            ['nama_menu' => 'Es Teh Jumbo', 'kategori' => 'Minuman', 'harga' => 7000],
            ['nama_menu' => 'Air Mineral', 'kategori' => 'Minuman', 'harga' => 5000],
            ['nama_menu' => 'Ice Lycheetea', 'kategori' => 'Minuman', 'harga' => 10000],
            ['nama_menu' => 'Ice Blackcurrent', 'kategori' => 'Minuman', 'harga' => 10000],
            ['nama_menu' => 'Ice Dark Chocolate', 'kategori' => 'Minuman', 'harga' => 12000],
            ['nama_menu' => 'Kopi Susu Wilcof', 'kategori' => 'Minuman', 'harga' => 12000],
            ['nama_menu' => 'Teh Tarik', 'kategori' => 'Minuman', 'harga' => 9000],
            ['nama_menu' => 'Es Jeruk', 'kategori' => 'Minuman', 'harga' => 6000],
            ['nama_menu' => 'Matcha Latte', 'kategori' => 'Minuman', 'harga' => 12000],
        ];

        foreach ($menus as $menu) {
            Menu::query()->firstOrCreate(
                ['nama_menu' => $menu['nama_menu']],
                [
                    'kategori' => $menu['kategori'],
                    'harga' => $menu['harga'],
                    'harga_varian' => $menu['harga_varian'] ?? null,
                    'keterangan_varian' => $menu['keterangan_varian'] ?? null,
                    'is_favorit' => $menu['is_favorit'] ?? false,
                    'is_baru' => $menu['is_baru'] ?? false,
                    'is_tersedia' => true,
                ],
            );
        }
    }
}
