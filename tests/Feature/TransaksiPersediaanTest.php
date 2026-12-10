<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\TransaksiPersediaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TransaksiPersediaanTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_only_the_incoming_form_by_default(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir']);
        $bahan = $this->createBahanBaku();

        $this->actingAs($admin)
            ->get(route('transaksi-persediaan.index'))
            ->assertOk()
            ->assertSee('Catat Bahan Masuk')
            ->assertDontSee('Catat Bahan Keluar')
            ->assertDontSee('Pesanan Pelanggan')
            ->assertSee('← Kembali ke Dashboard')
            ->assertSee(route('transaksi-persediaan.index', ['jenis' => 'keluar']), false)
            ->assertSee('data-stock="'.$bahan->stok_sekarang.'"', false)
            ->assertSee('Sisa stok terkini:', false);
    }

    public function test_admin_sees_only_the_outgoing_form_when_requested(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir']);

        $this->actingAs($admin)
            ->get(route('transaksi-persediaan.index', ['jenis' => 'keluar']))
            ->assertOk()
            ->assertSee('Catat Bahan Keluar')
            ->assertSee('Pesanan Pelanggan')
            ->assertDontSee('Catat Bahan Masuk');
    }

    public function test_unknown_transaction_mode_is_not_found(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir']);

        $this->actingAs($admin)
            ->get(route('transaksi-persediaan.index', ['jenis' => 'invalid']))
            ->assertNotFound();
    }

    public function test_admin_records_incoming_stock_with_audit_values_and_updates_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir']);
        $otherUser = User::factory()->create(['role' => 'owner']);
        $bahan = $this->createBahanBaku();

        $this->actingAs($admin)
            ->post(route('transaksi-persediaan.masuk'), [
                'bahan_baku_id' => $bahan->id,
                'jumlah' => '2.50',
                'keterangan' => 'Belanja malam',
                'user_id' => $otherUser->id,
            ])
            ->assertRedirectToRoute('transaksi-persediaan.index', ['jenis' => 'masuk'])
            ->assertSessionHas('status', 'Bahan masuk berhasil dicatat.');

        $this->assertSame('12.50', $bahan->refresh()->stok_sekarang);
        $this->assertDatabaseHas('transaksi_persediaan', [
            'bahan_baku_id' => $bahan->id,
            'user_id' => $admin->id,
            'jenis_transaksi' => 'masuk',
            'kategori_keluar' => null,
            'jumlah' => '2.50',
            'stok_sebelum' => '10.00',
            'stok_sesudah' => '12.50',
            'keterangan' => 'Belanja malam',
        ]);
        $this->assertNotNull(TransaksiPersediaan::query()->firstOrFail()->created_at);
    }

    public function test_admin_records_outgoing_stock_with_category_and_updates_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir']);
        $bahan = $this->createBahanBaku();

        $this->actingAs($admin)
            ->post(route('transaksi-persediaan.keluar'), [
                'bahan_baku_id' => $bahan->id,
                'kategori_keluar' => 'Pesanan Pelanggan',
                'jumlah' => '3.25',
                'keterangan' => 'Pesanan meja 2',
            ])
            ->assertRedirectToRoute('transaksi-persediaan.index', ['jenis' => 'keluar'])
            ->assertSessionHas('status', 'Bahan keluar berhasil dicatat.');

        $this->assertSame('6.75', $bahan->refresh()->stok_sekarang);
        $this->assertDatabaseHas('transaksi_persediaan', [
            'bahan_baku_id' => $bahan->id,
            'user_id' => $admin->id,
            'jenis_transaksi' => 'keluar',
            'kategori_keluar' => 'Pesanan Pelanggan',
            'jumlah' => '3.25',
            'stok_sebelum' => '10.00',
            'stok_sesudah' => '6.75',
            'keterangan' => 'Pesanan meja 2',
        ]);
        $this->assertNotNull(TransaksiPersediaan::query()->firstOrFail()->created_at);
    }

    public function test_outgoing_stock_above_available_quantity_is_rejected_without_writes(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir']);
        $bahan = $this->createBahanBaku(stok: 2);

        $this->actingAs($admin)
            ->from(route('transaksi-persediaan.index', ['jenis' => 'keluar']))
            ->post(route('transaksi-persediaan.keluar'), [
                'bahan_baku_id' => $bahan->id,
                'kategori_keluar' => 'Pengeluaran Lainnya',
                'jumlah' => '2.01',
            ])
            ->assertRedirectBackWithErrors([
                'jumlah' => 'Pengeluaran melebihi sisa stok tersedia.',
            ])
            ->assertRedirect(route('transaksi-persediaan.index', ['jenis' => 'keluar']));

        $this->assertSame('2.00', $bahan->refresh()->stok_sekarang);
        $this->assertDatabaseCount('transaksi_persediaan', 0);
    }

    public function test_missing_quantity_is_rejected_without_writes(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir']);
        $bahan = $this->createBahanBaku();

        $this->actingAs($admin)
            ->from(route('transaksi-persediaan.index', ['jenis' => 'masuk']))
            ->post(route('transaksi-persediaan.masuk'), [
                'bahan_baku_id' => $bahan->id,
            ])
            ->assertRedirectBackWithErrors(['jumlah' => 'Jumlah wajib diisi.'])
            ->assertRedirect(route('transaksi-persediaan.index', ['jenis' => 'masuk']));

        $this->assertSame('10.00', $bahan->refresh()->stok_sekarang);
        $this->assertDatabaseCount('transaksi_persediaan', 0);
    }

    #[DataProvider('nonPositiveAmounts')]
    public function test_non_positive_quantity_is_rejected_without_writes(int $jumlah): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir']);
        $bahan = $this->createBahanBaku();

        $this->actingAs($admin)
            ->from(route('transaksi-persediaan.index', ['jenis' => 'masuk']))
            ->post(route('transaksi-persediaan.masuk'), [
                'bahan_baku_id' => $bahan->id,
                'jumlah' => $jumlah,
            ])
            ->assertRedirectBackWithErrors(['jumlah' => 'Jumlah harus lebih dari 0.']);

        $this->assertSame('10.00', $bahan->refresh()->stok_sekarang);
        $this->assertDatabaseCount('transaksi_persediaan', 0);
    }

    public static function nonPositiveAmounts(): array
    {
        return [
            'zero' => [0],
            'negative' => [-1],
        ];
    }

    public function test_unlisted_outgoing_category_is_rejected_without_writes(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir']);
        $bahan = $this->createBahanBaku();

        $this->actingAs($admin)
            ->from(route('transaksi-persediaan.index', ['jenis' => 'keluar']))
            ->post(route('transaksi-persediaan.keluar'), [
                'bahan_baku_id' => $bahan->id,
                'kategori_keluar' => 'Kategori lain',
                'jumlah' => '1',
            ])
            ->assertRedirectBackWithErrors([
                'kategori_keluar' => 'Kategori pengeluaran tidak valid.',
            ]);

        $this->assertSame('10.00', $bahan->refresh()->stok_sekarang);
        $this->assertDatabaseCount('transaksi_persediaan', 0);
    }

    public function test_incoming_stock_that_exceeds_storage_limit_is_rejected_without_writes(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir']);
        $bahan = $this->createBahanBaku(stok: '9999999999.99');

        $this->actingAs($admin)
            ->from(route('transaksi-persediaan.index', ['jenis' => 'masuk']))
            ->post(route('transaksi-persediaan.masuk'), [
                'bahan_baku_id' => $bahan->id,
                'jumlah' => '0.01',
            ])
            ->assertRedirectBackWithErrors([
                'jumlah' => 'Hasil penambahan melebihi batas maksimum stok.',
            ]);

        $this->assertSame('9999999999.99', $bahan->refresh()->stok_sekarang);
        $this->assertDatabaseCount('transaksi_persediaan', 0);
    }

    public function test_non_admin_roles_cannot_open_transaction_forms(): void
    {
        foreach (['owner', 'koki'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))
                ->get(route('transaksi-persediaan.index'))
                ->assertForbidden();
        }
    }

    public function test_transaction_form_requires_authentication(): void
    {
        $this->get(route('transaksi-persediaan.index'))
            ->assertRedirect('/login');
    }

    private function createBahanBaku(int|float|string $stok = 10): BahanBaku
    {
        return BahanBaku::create([
            'nama_bahan' => 'Ayam Potong',
            'satuan' => 'kg',
            'stok_awal' => 10,
            'stok_sekarang' => $stok,
            'batas_minimum' => 2,
        ]);
    }
}
