<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $menus = Menu::query()
            ->orderBy('id')
            ->get([
                'id',
                'nama_menu',
                'kategori',
                'harga',
                'harga_varian',
                'keterangan_varian',
                'is_favorit',
                'is_baru',
                'is_tersedia',
            ]);

        return view('home', [
            'menus' => $menus,
            'categories' => Menu::CATEGORIES,
        ]);
    }
}
