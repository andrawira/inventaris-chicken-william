<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\TransaksiPersediaan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_roles_see_stock_alerts_and_daily_summary_with_admin_actions_only(): void
    {
        $this->travelTo(Carbon::parse('2026-12-10 10:00:00'));

        $ayam = $this->createBahanBaku('Ayam Potong', 0, 3);
        $minyak = $this->createBahanBaku('Minyak Goreng', 2, 5);
        $this->createBahanBaku('Cabai', 2, 2);
        $beras = $this->createBahanBaku('Beras', 10, 4);
        $admin = User::factory()->create(['role' => 'admin_kasir']);
        $this->createTransaksi($admin, $ayam, now());
        $this->createTransaksi($admin, $minyak, now()->subHours(1));
        $this->createTransaksi($admin, $beras, now()->subDay());

        foreach (['owner', 'admin_kasir', 'koki'] as $role) {
            $response = $this->actingAs(User::factory()->create(['role' => $role]))
                ->get(route('dashboard'))
                ->assertOk()
                ->assertSee('Total Jenis Bahan Baku')
                ->assertSee('Bahan Menipis / Habis')
                ->assertSee('Transaksi Hari Ini')
                ->assertSee(asset('images/chicken-william-logo.jpg'), false)
                ->assertSee('3 bahan perlu perhatian')
                ->assertSee('Ayam Potong')
                ->assertSee('Habis')
                ->assertSee('Minyak Goreng')
                ->assertSee('Menipis')
                ->assertSee('Cabai')
                ->assertSee('Kurang 3,00 kg untuk mencapai batas minimum')
                ->assertSee('Kurang 0,00 kg untuk mencapai batas minimum')
                ->assertSee('aria-label="Jumlah jenis bahan baku">4</p>', false)
                ->assertSee('aria-label="Jumlah bahan menipis atau habis">3</p>', false)
                ->assertSee('aria-label="Jumlah transaksi hari ini">2</p>', false);

            if ($role === 'admin_kasir') {
                $response->assertSee('+ Bahan Masuk')
                    ->assertSee('- Bahan Keluar')
                    ->assertSee(route('transaksi-persediaan.index', ['jenis' => 'masuk']), false)
                    ->assertSee(route('transaksi-persediaan.index', ['jenis' => 'keluar']), false);

                $this->assertSame(1, substr_count(
                    $response->getContent(),
                    'href="'.route('transaksi-persediaan.index', ['jenis' => 'masuk']).'"',
                ));
                $this->assertSame(1, substr_count(
                    $response->getContent(),
                    'href="'.route('transaksi-persediaan.index', ['jenis' => 'keluar']).'"',
                ));
            } elseif ($role === 'owner') {
                $response->assertSee('belanja malam');
            } else {
                $response->assertSee('rush hour')
                    ->assertDontSee('+ Bahan Masuk')
                    ->assertDontSee('- Bahan Keluar');
            }
        }
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect('/login');
    }

    private function createBahanBaku(string $nama, int $stok, int $batasMinimum): BahanBaku
    {
        return BahanBaku::create([
            'nama_bahan' => $nama,
            'satuan' => 'kg',
            'stok_awal' => 10,
            'stok_sekarang' => $stok,
            'batas_minimum' => $batasMinimum,
        ]);
    }

    private function createTransaksi(User $user, BahanBaku $bahanBaku, Carbon $createdAt): TransaksiPersediaan
    {
        $transaksi = new TransaksiPersediaan([
            'bahan_baku_id' => $bahanBaku->id,
            'user_id' => $user->id,
            'jenis_transaksi' => 'masuk',
            'jumlah' => '1.00',
            'stok_sebelum' => '1.00',
            'stok_sesudah' => '2.00',
        ]);
        $transaksi->created_at = $createdAt;
        $transaksi->save();

        return $transaksi;
    }
}
