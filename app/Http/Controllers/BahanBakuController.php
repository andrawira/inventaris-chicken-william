<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BahanBakuController extends Controller
{
    public function index(Request $request): View
    {
        $bahanBaku = BahanBaku::query()
            ->when($request->filled('cari'), fn ($query) => $query->where('nama_bahan', 'like', '%'.$request->string('cari').'%'))
            ->orderBy('nama_bahan')
            ->paginate(12)
            ->withQueryString();

        return view('bahan-baku.index', compact('bahanBaku'));
    }

    public function create(): View
    {
        return view('bahan-baku.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:255', 'unique:bahan_baku,nama_bahan'],
            'satuan' => ['required', 'string', 'max:30'],
            'stok_awal' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'batas_minimum' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
        ], [
            'nama_bahan.required' => 'Nama bahan tidak boleh kosong.',
            'nama_bahan.string' => 'Nama bahan harus berupa teks.',
            'nama_bahan.max' => 'Nama bahan maksimal 255 karakter.',
            'nama_bahan.unique' => 'Nama bahan sudah terdaftar.',
            'satuan.required' => 'Satuan wajib diisi.',
            'satuan.string' => 'Satuan harus berupa teks.',
            'satuan.max' => 'Satuan maksimal 30 karakter.',
            'stok_awal.required' => 'Stok awal wajib diisi.',
            'stok_awal.numeric' => 'Stok awal harus berupa angka.',
            'stok_awal.decimal' => 'Stok awal maksimal memiliki dua angka di belakang koma.',
            'stok_awal.min' => 'Stok awal tidak boleh negatif.',
            'stok_awal.max' => 'Stok awal terlalu besar.',
            'batas_minimum.required' => 'Batas minimum wajib diisi.',
            'batas_minimum.numeric' => 'Batas minimum harus berupa angka.',
            'batas_minimum.decimal' => 'Batas minimum maksimal memiliki dua angka di belakang koma.',
            'batas_minimum.min' => 'Batas minimum tidak boleh negatif.',
            'batas_minimum.max' => 'Batas minimum terlalu besar.',
        ]);

        $validated['stok_sekarang'] = $validated['stok_awal'];
        BahanBaku::create($validated);

        return redirect()->route('bahan-baku.index')->with('status', 'Data bahan baku berhasil ditambahkan.');
    }

    public function edit(BahanBaku $bahanBaku): View
    {
        return view('bahan-baku.edit', compact('bahanBaku'));
    }

    public function update(Request $request, BahanBaku $bahanBaku): RedirectResponse
    {
        $validated = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:255', Rule::unique('bahan_baku', 'nama_bahan')->ignore($bahanBaku)],
            'satuan' => ['required', 'string', 'max:30'],
            'stok_awal' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'batas_minimum' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
        ], [
            'nama_bahan.required' => 'Nama bahan tidak boleh kosong.',
            'nama_bahan.string' => 'Nama bahan harus berupa teks.',
            'nama_bahan.max' => 'Nama bahan maksimal 255 karakter.',
            'nama_bahan.unique' => 'Nama bahan sudah terdaftar.',
            'satuan.required' => 'Satuan wajib diisi.',
            'satuan.string' => 'Satuan harus berupa teks.',
            'satuan.max' => 'Satuan maksimal 30 karakter.',
            'stok_awal.required' => 'Stok awal wajib diisi.',
            'stok_awal.numeric' => 'Stok awal harus berupa angka.',
            'stok_awal.decimal' => 'Stok awal maksimal memiliki dua angka di belakang koma.',
            'stok_awal.min' => 'Stok awal tidak boleh negatif.',
            'stok_awal.max' => 'Stok awal terlalu besar.',
            'batas_minimum.required' => 'Batas minimum wajib diisi.',
            'batas_minimum.numeric' => 'Batas minimum harus berupa angka.',
            'batas_minimum.decimal' => 'Batas minimum maksimal memiliki dua angka di belakang koma.',
            'batas_minimum.min' => 'Batas minimum tidak boleh negatif.',
            'batas_minimum.max' => 'Batas minimum terlalu besar.',
        ]);

        $bahanBaku->update($validated);

        return redirect()->route('bahan-baku.index')->with('status', 'Data bahan baku berhasil diperbarui.');
    }

    public function updateMinimum(Request $request, BahanBaku $bahanBaku): RedirectResponse
    {
        $validated = $request->validate([
            'batas_minimum' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
        ], [
            'batas_minimum.required' => 'Batas minimum wajib diisi.',
            'batas_minimum.numeric' => 'Batas minimum harus berupa angka.',
            'batas_minimum.decimal' => 'Batas minimum maksimal memiliki dua angka di belakang koma.',
            'batas_minimum.min' => 'Batas minimum tidak boleh negatif.',
            'batas_minimum.max' => 'Batas minimum terlalu besar.',
        ]);

        $bahanBaku->update($validated);

        return redirect()->route('bahan-baku.index')->with('status', 'Batas minimum berhasil diperbarui.');
    }

    public function destroy(BahanBaku $bahanBaku): RedirectResponse
    {
        if ($bahanBaku->transaksiPersediaan()->exists()) {
            return redirect()->route('bahan-baku.index')->with('error', 'Bahan baku tidak dapat dihapus karena sudah memiliki Riwayat Stok.');
        }

        $bahanBaku->delete();

        return redirect()->route('bahan-baku.index')->with('status', 'Data bahan baku berhasil dihapus.');
    }
}
