<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_bahan', 'satuan', 'stok_awal', 'stok_sekarang', 'batas_minimum'])]
class BahanBaku extends Model
{
    protected $table = 'bahan_baku';

    protected function casts(): array
    {
        return [
            'stok_awal' => 'decimal:2',
            'stok_sekarang' => 'decimal:2',
            'batas_minimum' => 'decimal:2',
        ];
    }

    public function transaksiPersediaan(): HasMany
    {
        return $this->hasMany(TransaksiPersediaan::class);
    }
}
