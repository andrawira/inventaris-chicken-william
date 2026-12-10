<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\TransaksiPersediaan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RiwayatTransaksiControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_and_admin_can_view_history_but_koki_and_guests_cannot(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'owner']))
            ->get(route('riwayat-transaksi.index'))
            ->assertOk()
            ->assertSee('Riwayat Transaksi');

        $this->actingAs(User::factory()->create(['role' => 'admin_kasir']))
            ->get(route('riwayat-transaksi.index'))
            ->assertOk();

        $this->actingAs(User::factory()->create(['role' => 'koki']))
            ->get(route('riwayat-transaksi.index'))
            ->assertForbidden();

        auth()->logout();

        $this->get(route('riwayat-transaksi.index'))
            ->assertRedirect('/login');
    }

    public function test_date_material_type_and_category_filters_only_show_matching_transactions(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir']);
        $ayam = $this->createBahanBaku('Ayam Potong');
        $tepung = $this->createBahanBaku('Tepung Bumbu');

        $this->createTransaksi($admin, $ayam, 'keluar', 'Pesanan Pelanggan', '2026-12-10 09:00:00');
        $this->createTransaksi($admin, $ayam, 'keluar', 'Compliment', '2026-12-10 11:00:00');
        $this->createTransaksi($admin, $tepung, 'keluar', 'Pesanan Pelanggan', '2026-12-10 08:00:00');
        $this->createTransaksi($admin, $ayam, 'keluar', 'Pesanan Pelanggan', '2026-12-09 10:00:00');

        $this->actingAs($admin)
            ->get(route('riwayat-transaksi.index', [
                'tanggal_mulai' => '2026-12-10',
                'tanggal_selesai' => '2026-12-10',
                'bahan_baku_id' => $ayam->id,
                'jenis' => 'keluar',
                'kategori' => 'Pesanan',
            ]))
            ->assertOk()
            ->assertSee('10/12/2026 09:00')
            ->assertSee('Ayam Potong')
            ->assertSee('Pesanan')
            ->assertDontSee('10/12/2026 11:00')
            ->assertDontSee('09/12/2026 10:00');
    }

    public function test_history_is_newest_first_and_displays_audit_details(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir', 'nama' => 'Kasir Utama']);
        $bahan = $this->createBahanBaku('Minyak Goreng');

        $this->createTransaksi($admin, $bahan, 'keluar', 'Compliment', '2026-12-10 09:00:00');
        $this->createTransaksi($admin, $bahan, 'masuk', null, '2026-12-10 10:00:00');

        $this->actingAs($admin)
            ->get(route('riwayat-transaksi.index'))
            ->assertOk()
            ->assertSeeInOrder([
                '10/12/2026 10:00',
                '10/12/2026 09:00',
            ])
            ->assertSee('Minyak Goreng')
            ->assertSee('Masuk')
            ->assertSee('Keluar')
            ->assertSee('Lainnya')
            ->assertSee('Compliment')
            ->assertSee('0,50')
            ->assertSee('10,00')
            ->assertSee('9,50')
            ->assertSee('Kasir Utama');
    }

    public function test_lainnya_category_includes_other_outgoing_transactions_and_excludes_compliments(): void
    {
        $admin = User::factory()->create(['role' => 'admin_kasir']);
        $bahan = $this->createBahanBaku('Beras');

        $this->createTransaksi($admin, $bahan, 'masuk', null, '2026-12-10 08:00:00');
        $this->createTransaksi($admin, $bahan, 'keluar', 'Pengeluaran Lainnya', '2026-12-10 09:00:00');
        $this->createTransaksi($admin, $bahan, 'keluar', 'Compliment', '2026-12-10 10:00:00');

        $this->actingAs($admin)
            ->get(route('riwayat-transaksi.index', ['kategori' => 'Lainnya']))
            ->assertOk()
            ->assertSee('10/12/2026 09:00')
            ->assertSee('10/12/2026 08:00')
            ->assertDontSee('10/12/2026 10:00');
    }

    public function test_end_date_before_start_date_is_rejected(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'owner']))
            ->from(route('riwayat-transaksi.index'))
            ->get(route('riwayat-transaksi.index', [
                'tanggal_mulai' => '2026-12-10',
                'tanggal_selesai' => '2026-12-09',
            ]))
            ->assertRedirectBackWithErrors([
                'tanggal_selesai' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            ]);
    }

    private function createBahanBaku(string $nama): BahanBaku
    {
        return BahanBaku::create([
            'nama_bahan' => $nama,
            'satuan' => 'kg',
            'stok_awal' => '10.00',
            'stok_sekarang' => '10.00',
            'batas_minimum' => '2.00',
        ]);
    }

    private function createTransaksi(
        User $user,
        BahanBaku $bahanBaku,
        string $jenis,
        ?string $kategori,
        string $createdAt,
    ): TransaksiPersediaan {
        $transaksi = new TransaksiPersediaan([
            'bahan_baku_id' => $bahanBaku->id,
            'user_id' => $user->id,
            'jenis_transaksi' => $jenis,
            'kategori_keluar' => $kategori,
            'jumlah' => '0.50',
            'stok_sebelum' => '10.00',
            'stok_sesudah' => $jenis === 'masuk' ? '10.50' : '9.50',
        ]);
        $transaksi->created_at = Carbon::parse($createdAt);
        $transaksi->save();

        return $transaksi;
    }
}
