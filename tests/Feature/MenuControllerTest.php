<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_owner_and_admin_can_open_menu_management(): void
    {
        foreach (['owner', 'admin_kasir'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))
                ->get(route('menu.index'))
                ->assertOk()
                ->assertSee('Tambah Menu Baru');
        }

        $this->actingAs(User::factory()->create(['role' => 'koki']))
            ->get(route('menu.index'))
            ->assertForbidden();

        auth()->logout();

        $this->get(route('menu.index'))
            ->assertRedirect('/login');
    }

    public function test_admin_can_add_a_menu_with_a_variant_and_default_available_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir']);

        $this->actingAs($admin)
            ->post(route('menu.store'), [
                'nama_menu' => 'Nasi Ayam Uji',
                'kategori' => 'Paket Nasi Ayam',
                'harga' => '21000',
                'harga_varian' => '23000',
                'keterangan_varian' => 'FC / Boneless',
                'is_favorit' => '1',
                'is_tersedia' => '0',
            ])
            ->assertRedirectToRoute('menu.index')
            ->assertSessionHas('status', 'Menu berhasil ditambahkan.');

        $this->assertDatabaseHas('menus', [
            'nama_menu' => 'Nasi Ayam Uji',
            'kategori' => 'Paket Nasi Ayam',
            'harga' => 21000,
            'harga_varian' => 23000,
            'keterangan_varian' => 'FC / Boneless',
            'is_favorit' => true,
            'is_baru' => false,
            'is_tersedia' => true,
        ]);
    }

    public function test_owner_can_change_menu_availability_in_one_request(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $menu = $this->createMenu();

        $this->actingAs($owner)
            ->patch(route('menu.status', $menu), ['is_tersedia' => '0'])
            ->assertRedirectToRoute('menu.index')
            ->assertSessionHas('status', 'Menu ditandai habis.');

        $this->assertFalse($menu->refresh()->is_tersedia);

        $this->patch(route('menu.status', $menu), ['is_tersedia' => '1'])
            ->assertSessionHas('status', 'Menu ditandai tersedia.');

        $this->assertTrue($menu->refresh()->is_tersedia);
    }

    public function test_cook_cannot_add_or_change_menu_availability(): void
    {
        $cook = User::factory()->create(['role' => 'koki']);
        $menu = $this->createMenu();

        $this->actingAs($cook)
            ->post(route('menu.store'), [
                'nama_menu' => 'Menu Terlarang',
                'kategori' => 'Snack',
                'harga' => 10000,
            ])
            ->assertForbidden();

        $this->patch(route('menu.status', $menu), ['is_tersedia' => '0'])
            ->assertForbidden();

        $this->assertTrue($menu->refresh()->is_tersedia);
        $this->assertDatabaseMissing('menus', ['nama_menu' => 'Menu Terlarang']);
    }

    public function test_invalid_category_is_rejected_without_creating_a_menu(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'owner']))
            ->from(route('menu.index'))
            ->post(route('menu.store'), [
                'nama_menu' => 'Menu Kategori Invalid',
                'kategori' => 'Kategori Lain',
                'harga' => 10000,
            ])
            ->assertRedirectBackWithErrors([
                'kategori' => 'Kategori menu tidak valid.',
            ]);

        $this->assertDatabaseMissing('menus', ['nama_menu' => 'Menu Kategori Invalid']);
    }

    private function createMenu(): Menu
    {
        return Menu::query()->create([
            'nama_menu' => 'Menu Tes',
            'kategori' => 'Paket Nasi Ayam',
            'harga' => 19000,
        ]);
    }
}
