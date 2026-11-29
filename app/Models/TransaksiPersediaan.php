<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiPersediaan extends Model
{
    protected $table = 'transaksi_persediaan';

    public const UPDATED_AT = null;

    protected $fillable = [
        'bahan_baku_id',
        'user_id',
        'jenis_transaksi',
        'kategori_keluar',
        'jumlah',
        'stok_sebelum',
        'stok_sesudah',
        'keterangan',
    ];

    public function bahanBaku(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
