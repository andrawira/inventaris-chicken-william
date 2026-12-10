<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $menus = Menu::query()
            ->orderBy('id')
            ->paginate(30);

        return view('menu.index', [
            'menus' => $menus,
            'categories' => Menu::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:120', 'unique:menus,nama_menu'],
            'kategori' => ['required', Rule::in(Menu::CATEGORIES)],
            'harga' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'harga_varian' => ['nullable', 'integer', 'min:0', 'max:4294967295'],
            'keterangan_varian' => ['nullable', 'string', 'max:80'],
            'is_favorit' => ['sometimes', 'boolean'],
            'is_baru' => ['sometimes', 'boolean'],
        ], [
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'nama_menu.max' => 'Nama menu maksimal 120 karakter.',
            'nama_menu.unique' => 'Nama menu sudah terdaftar.',
            'kategori.required' => 'Kategori menu wajib dipilih.',
            'kategori.in' => 'Kategori menu tidak valid.',
            'harga.required' => 'Harga menu wajib diisi.',
            'harga.integer' => 'Harga harus berupa bilangan bulat.',
            'harga.min' => 'Harga tidak boleh negatif.',
            'harga.max' => 'Harga melebihi batas maksimum.',
            'harga_varian.integer' => 'Harga varian harus berupa bilangan bulat.',
            'harga_varian.min' => 'Harga varian tidak boleh negatif.',
            'harga_varian.max' => 'Harga varian melebihi batas maksimum.',
            'keterangan_varian.max' => 'Keterangan varian maksimal 80 karakter.',
        ]);

        Menu::query()->create([
            'nama_menu' => $validated['nama_menu'],
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'harga_varian' => $validated['harga_varian'] ?? null,
            'keterangan_varian' => $validated['keterangan_varian'] ?? null,
            'is_favorit' => $validated['is_favorit'] ?? false,
            'is_baru' => $validated['is_baru'] ?? false,
            'is_tersedia' => true,
        ]);

        return redirect()->route('menu.index')->with('status', 'Menu berhasil ditambahkan.');
    }

    public function updateAvailability(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'is_tersedia' => ['required', 'boolean'],
        ], [
            'is_tersedia.required' => 'Status ketersediaan wajib dipilih.',
            'is_tersedia.boolean' => 'Status ketersediaan tidak valid.',
        ]);

        $menu->update(['is_tersedia' => $validated['is_tersedia']]);

        return redirect()->route('menu.index')->with(
            'status',
            $menu->is_tersedia ? 'Menu ditandai tersedia.' : 'Menu ditandai habis.',
        );
    }
}
