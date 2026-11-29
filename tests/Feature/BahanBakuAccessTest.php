<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\TransaksiPersediaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BahanBakuAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_roles_can_view_and_search_bahan_baku(): void
    {
        $bahan = BahanBaku::create([
            'nama_bahan' => 'Ayam Potong',
            'satuan' => 'potong',
            'stok_awal' => 20,
            'stok_sekarang' => 16,
            'batas_minimum' => 5,
        ]);

        foreach (['owner', 'admin_kasir', 'koki'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))
                ->get('/bahan-baku?cari=Ayam')
                ->assertOk()
                ->assertSee($bahan->nama_bahan);
        }

        $this->actingAs(User::factory()->create(['role' => 'koki']))
            ->get('/bahan-baku?cari=Beras')
            ->assertOk()
            ->assertDontSee($bahan->nama_bahan);
    }

    public function test_admin_can_create_update_and_delete_bahan_baku(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir']);

        $this->actingAs($admin)->post('/bahan-baku', [
            'nama_bahan' => 'Beras',
            'satuan' => 'kg',
            'stok_awal' => 15,
            'batas_minimum' => 3,
        ])->assertRedirect(route('bahan-baku.index'));

        $bahan = BahanBaku::where('nama_bahan', 'Beras')->firstOrFail();
        $this->assertSame('15.00', $bahan->stok_sekarang);

        $this->put(route('bahan-baku.update', $bahan), [
            'nama_bahan' => 'Beras Premium',
            'satuan' => 'kg',
            'stok_awal' => 20,
            'batas_minimum' => 4,
        ])->assertRedirect(route('bahan-baku.index'));

        $bahan->refresh();
        $this->assertSame('Beras Premium', $bahan->nama_bahan);
        $this->assertSame('20.00', $bahan->stok_awal);
        $this->assertSame('15.00', $bahan->stok_sekarang);

        $this->delete(route('bahan-baku.destroy', $bahan))
            ->assertRedirect(route('bahan-baku.index'));
        $this->assertDatabaseMissing('bahan_baku', ['id' => $bahan->id]);
    }

    public function test_owner_can_update_only_the_minimum_stock(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $bahan = BahanBaku::create([
            'nama_bahan' => 'Minyak Goreng',
            'satuan' => 'liter',
            'stok_awal' => 10,
            'stok_sekarang' => 8,
            'batas_minimum' => 2,
        ]);

        $this->actingAs($owner)
            ->patch(route('bahan-baku.update-minimum', $bahan), ['batas_minimum' => 4])
            ->assertRedirect(route('bahan-baku.index'));

        $this->assertSame('4.00', $bahan->refresh()->batas_minimum);

        $this->post('/bahan-baku', [
            'nama_bahan' => 'Beras',
            'satuan' => 'kg',
            'stok_awal' => 10,
            'batas_minimum' => 2,
        ])->assertForbidden();
    }

    public function test_koki_cannot_change_bahan_baku_and_admin_cannot_change_owner_only_minimum_route(): void
    {
        $bahan = BahanBaku::create([
            'nama_bahan' => 'Es Batu',
            'satuan' => 'pack',
            'stok_awal' => 10,
            'stok_sekarang' => 10,
            'batas_minimum' => 2,
        ]);

        $this->actingAs(User::factory()->create(['role' => 'koki']))
            ->get('/bahan-baku/tambah')
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'admin_kasir']))
            ->patch(route('bahan-baku.update-minimum', $bahan), ['batas_minimum' => 4])
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'operator']))
            ->get('/bahan-baku')
            ->assertForbidden();
    }

    public function test_negative_values_and_empty_names_are_rejected(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin_kasir']))
            ->from('/bahan-baku/tambah')
            ->post('/bahan-baku', [
                'nama_bahan' => '',
                'satuan' => 'kg',
                'stok_awal' => -1,
                'batas_minimum' => -2,
            ])
            ->assertRedirect('/bahan-baku/tambah')
            ->assertSessionHasErrors(['nama_bahan', 'stok_awal', 'batas_minimum']);

        $this->assertDatabaseCount('bahan_baku', 0);
    }

    public function test_bahan_with_stock_history_cannot_be_deleted(): void
    {
        $bahan = BahanBaku::create([
            'nama_bahan' => 'Tepung',
            'satuan' => 'kg',
            'stok_awal' => 10,
            'stok_sekarang' => 10,
            'batas_minimum' => 2,
        ]);
        $admin = User::factory()->create(['role' => 'admin_kasir']);

        TransaksiPersediaan::create([
            'bahan_baku_id' => $bahan->id,
            'user_id' => $admin->id,
            'jenis_transaksi' => 'masuk',
            'jumlah' => 1,
            'stok_sebelum' => 10,
            'stok_sesudah' => 11,
        ]);

        $this->actingAs($admin)
            ->delete(route('bahan-baku.destroy', $bahan))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('bahan_baku', ['id' => $bahan->id]);
    }

    public function test_bahan_baku_pages_require_authentication(): void
    {
        $this->get('/bahan-baku')->assertRedirect('/login');
    }

    public function test_demo_seeder_creates_the_three_accounts_and_eight_bahan_baku(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('bahan_baku', 8);

        foreach ([
            'owner' => 'owner',
            'admin_kasir' => 'admin_kasir',
            'koki' => 'koki',
        ] as $username => $role) {
            $user = User::where('username', $username)->firstOrFail();
            $this->assertSame($role, $user->role);
            $this->assertTrue(Hash::check('password', $user->password_hash));
        }
    }
}
