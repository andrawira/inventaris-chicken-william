<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nama_menu',
    'kategori',
    'harga',
    'harga_varian',
    'keterangan_varian',
    'is_favorit',
    'is_baru',
    'is_tersedia',
])]
class Menu extends Model
{
    public const CATEGORIES = [
        'Paket Nasi Ayam',
        'New Menu',
        'Paket Ricebowl',
        'Paket Hemat',
        'Paket Bundling',
        'Snack',
        'Add-On',
        'Sauce',
        'Minuman',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'harga_varian' => 'integer',
            'is_favorit' => 'boolean',
            'is_baru' => 'boolean',
            'is_tersedia' => 'boolean',
        ];
    }
}
