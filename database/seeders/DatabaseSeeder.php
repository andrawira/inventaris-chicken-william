<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['nama' => 'Pemilik Chicken William', 'username' => 'owner', 'role' => 'owner'],
            ['nama' => 'Admin Kasir', 'username' => 'admin_kasir', 'role' => 'admin_kasir'],
            ['nama' => 'Koki', 'username' => 'koki', 'role' => 'koki'],
        ] as $account) {
            User::firstOrCreate(
                ['username' => $account['username']],
                [
                    'nama' => $account['nama'],
                    'role' => $account['role'],
                    'password_hash' => Hash::make('password'),
                ],
            );
        }

        foreach ([
            ['nama_bahan' => 'Ayam Potong', 'satuan' => 'potong', 'stok_awal' => 80, 'batas_minimum' => 15],
            ['nama_bahan' => 'Tepung Bumbu', 'satuan' => 'kg', 'stok_awal' => 20, 'batas_minimum' => 5],
            ['nama_bahan' => 'Minyak Goreng', 'satuan' => 'liter', 'stok_awal' => 30, 'batas_minimum' => 8],
            ['nama_bahan' => 'Beras', 'satuan' => 'kg', 'stok_awal' => 25, 'batas_minimum' => 7],
            ['nama_bahan' => 'Sambal/Cabai', 'satuan' => 'kg', 'stok_awal' => 8, 'batas_minimum' => 2],
            ['nama_bahan' => 'Kemasan Box', 'satuan' => 'pcs', 'stok_awal' => 200, 'batas_minimum' => 50],
            ['nama_bahan' => 'Plastik Kresek', 'satuan' => 'pcs', 'stok_awal' => 300, 'batas_minimum' => 75],
            ['nama_bahan' => 'Es Batu', 'satuan' => 'pack', 'stok_awal' => 20, 'batas_minimum' => 5],
        ] as $bahan) {
            BahanBaku::firstOrCreate(
                ['nama_bahan' => $bahan['nama_bahan']],
                [...$bahan, 'stok_sekarang' => $bahan['stok_awal']],
            );
        }

        $this->call(MenuSeeder::class);
    }
}
