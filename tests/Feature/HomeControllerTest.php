<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_the_public_landing_page_and_all_seeded_menu_items(): void
    {
        $this->seed(MenuSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('CHICKEN WILLIAM')
            ->assertSee('The Best Boneless Chicken In Town')
            ->assertSee('0821-1000-9878')
            ->assertSee('https://wa.me/6282110009878')
            ->assertSee('FREE Upsize Nasi')
            ->assertSee('Deliv Area PBB')
            ->assertSee('GoFood')
            ->assertSee('GrabFood')
            ->assertSee('ShopeeFood')
            ->assertSee('Nasi Fried Chicken (Paha Atas)')
            ->assertSee('Nasi Classic FC')
            ->assertSee('Favorit')
            ->assertSee('Tersedia')
            ->assertSee(asset('images/chicken-william-logo.jpg'), false)
            ->assertSee(route('login'));

        $this->assertDatabaseCount('menus', 71);

        $variant = Menu::query()
            ->where('nama_menu', 'Nasi Classic FC / Boneless Sambal Geprek + Bayem Crispy')
            ->firstOrFail();
        $this->assertSame(21000, $variant->harga);
        $this->assertSame(23000, $variant->harga_varian);
        $this->assertSame('FC / Boneless', $variant->keterangan_varian);
        $this->assertTrue($variant->is_baru);
    }

    public function test_menu_seeder_is_repeatable_and_keeps_availability_changes(): void
    {
        $this->seed(MenuSeeder::class);
        $menu = Menu::query()->where('nama_menu', 'Es Teh')->firstOrFail();
        $menu->update(['is_tersedia' => false]);

        $this->seed(MenuSeeder::class);

        $this->assertDatabaseCount('menus', 71);
        $this->assertFalse($menu->refresh()->is_tersedia);
    }

    public function test_authenticated_staff_see_a_dashboard_link_instead_of_login(): void
    {
        $response = $this->actingAs(User::factory()->create(['role' => 'admin_kasir']))
            ->get('/')
            ->assertOk()
            ->assertSee('Dashboard Inventaris')
            ->assertSee(route('dashboard'))
            ->assertDontSee('Login');

        $response->assertSee('Kelola Ketersediaan Menu');
    }
}
