<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\TransaksiPersediaan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $mulaiHariIni = now()->startOfDay();
        $mulaiBesok = $mulaiHariIni->copy()->addDay();

        $jumlahBahanBaku = BahanBaku::query()->count();
        $jumlahStokAlert = BahanBaku::query()
            ->whereColumn('stok_sekarang', '<=', 'batas_minimum')
            ->count();
        $jumlahTransaksiHariIni = TransaksiPersediaan::query()
            ->where('created_at', '>=', $mulaiHariIni)
            ->where('created_at', '<', $mulaiBesok)
            ->count();
        $stokAlert = BahanBaku::query()
            ->whereColumn('stok_sekarang', '<=', 'batas_minimum')
            ->orderBy('stok_sekarang')
            ->orderByDesc('batas_minimum')
            ->get(['id', 'nama_bahan', 'satuan', 'stok_sekarang', 'batas_minimum']);

        $pesanPeran = match (auth()->user()->role) {
            'owner' => 'Pantau kebutuhan belanja malam dan pastikan stok siap untuk operasional berikutnya.',
            'admin_kasir' => 'Perbarui stok masuk dan keluar agar ketersediaan bahan selalu akurat.',
            'koki' => 'Periksa bahan yang perlu disiapkan untuk mengantisipasi rush hour.',
        };

        return view('dashboard', compact(
            'jumlahBahanBaku',
            'jumlahStokAlert',
            'jumlahTransaksiHariIni',
            'stokAlert',
            'pesanPeran',
        ));
    }
}
