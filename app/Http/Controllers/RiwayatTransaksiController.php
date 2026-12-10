<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\TransaksiPersediaan;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatTransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $kategoriTransaksi = ['Pesanan', 'Compliment', 'Lainnya'];
        $filter = $request->validate([
            'tanggal_mulai' => ['nullable', 'date_format:Y-m-d'],
            'tanggal_selesai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:tanggal_mulai'],
            'bahan_baku_id' => ['nullable', 'integer', 'exists:bahan_baku,id'],
            'jenis' => ['nullable', 'in:masuk,keluar'],
            'kategori' => ['nullable', 'in:Pesanan,Compliment,Lainnya'],
        ], [
            'tanggal_mulai.date_format' => 'Tanggal mulai tidak valid.',
            'tanggal_selesai.date_format' => 'Tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'bahan_baku_id.integer' => 'Pilihan bahan baku tidak valid.',
            'bahan_baku_id.exists' => 'Bahan baku yang dipilih tidak ditemukan.',
            'jenis.in' => 'Jenis transaksi tidak valid.',
            'kategori.in' => 'Kategori transaksi tidak valid.',
        ]);

        $transaksi = TransaksiPersediaan::query()
            ->with([
                'bahanBaku:id,nama_bahan,satuan',
                'user:id,nama',
            ])
            ->when($filter['tanggal_mulai'] ?? null, function (Builder $query, string $tanggal): void {
                $query->where('created_at', '>=', Carbon::parse($tanggal)->startOfDay());
            })
            ->when($filter['tanggal_selesai'] ?? null, function (Builder $query, string $tanggal): void {
                $query->where('created_at', '<', Carbon::parse($tanggal)->addDay()->startOfDay());
            })
            ->when($filter['bahan_baku_id'] ?? null, function (Builder $query, string $bahanBakuId): void {
                $query->where('bahan_baku_id', $bahanBakuId);
            })
            ->when($filter['jenis'] ?? null, function (Builder $query, string $jenis): void {
                $query->where('jenis_transaksi', $jenis);
            })
            ->when($filter['kategori'] ?? null, function (Builder $query, string $kategori): void {
                if ($kategori === 'Pesanan') {
                    $query->where('kategori_keluar', 'Pesanan Pelanggan');

                    return;
                }

                if ($kategori === 'Compliment') {
                    $query->where('kategori_keluar', 'Compliment');

                    return;
                }

                $query->where(function (Builder $query): void {
                    $query->whereNull('kategori_keluar')
                        ->orWhere('kategori_keluar', 'Pengeluaran Lainnya');
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $bahanBaku = BahanBaku::query()
            ->orderBy('nama_bahan')
            ->get(['id', 'nama_bahan']);

        return view('riwayat-transaksi.index', compact('transaksi', 'bahanBaku', 'kategoriTransaksi', 'filter'));
    }
}
