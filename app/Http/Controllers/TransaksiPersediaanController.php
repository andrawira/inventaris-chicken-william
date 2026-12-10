<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\TransaksiPersediaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransaksiPersediaanController extends Controller
{
    private const MAX_STOK_PER_SERATUS = 999_999_999_999;

    private const KATEGORI_KELUAR = [
        'Pesanan Pelanggan',
        'Compliment',
        'Pengeluaran Lainnya',
    ];

    public function index(Request $request): View
    {
        $jenis = $request->query('jenis', 'masuk');
        abort_unless(is_string($jenis) && in_array($jenis, ['masuk', 'keluar'], true), 404);

        return view('transaksi-persediaan.index', [
            'bahanBaku' => BahanBaku::query()
                ->orderBy('nama_bahan')
                ->get(['id', 'nama_bahan', 'satuan', 'stok_sekarang']),
            'kategoriKeluar' => self::KATEGORI_KELUAR,
            'jenis' => $jenis,
        ]);
    }

    public function storeMasuk(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(), $this->messages());

        $this->catatTransaksi($validated, 'masuk');

        return redirect()->route('transaksi-persediaan.index', ['jenis' => 'masuk'])
            ->with('status', 'Bahan masuk berhasil dicatat.');
    }

    public function storeKeluar(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            array_merge($this->rules(), [
                'kategori_keluar' => ['required', Rule::in(self::KATEGORI_KELUAR)],
            ]),
            $this->messages(),
        );

        $this->catatTransaksi($validated, 'keluar');

        return redirect()->route('transaksi-persediaan.index', ['jenis' => 'keluar'])
            ->with('status', 'Bahan keluar berhasil dicatat.');
    }

    private function rules(): array
    {
        return [
            'bahan_baku_id' => ['required', 'integer', 'exists:bahan_baku,id'],
            'jumlah' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999.99'],
            'keterangan' => ['nullable', 'string', 'max:5000'],
        ];
    }

    private function messages(): array
    {
        return [
            'bahan_baku_id.required' => 'Bahan baku wajib dipilih.',
            'bahan_baku_id.integer' => 'Pilihan bahan baku tidak valid.',
            'bahan_baku_id.exists' => 'Bahan baku yang dipilih tidak ditemukan.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.numeric' => 'Jumlah harus berupa angka.',
            'jumlah.decimal' => 'Jumlah maksimal memiliki dua angka di belakang koma.',
            'jumlah.min' => 'Jumlah harus lebih dari 0.',
            'jumlah.max' => 'Jumlah melebihi batas maksimum.',
            'keterangan.string' => 'Keterangan harus berupa teks.',
            'keterangan.max' => 'Keterangan maksimal 5000 karakter.',
            'kategori_keluar.required' => 'Kategori pengeluaran wajib dipilih.',
            'kategori_keluar.in' => 'Kategori pengeluaran tidak valid.',
        ];
    }

    /**
     * @param  array{bahan_baku_id: int|string, jumlah: int|float|string, keterangan?: string|null, kategori_keluar?: string}  $validated
     * @param  'masuk'|'keluar'  $jenisTransaksi
     */
    private function catatTransaksi(array $validated, string $jenisTransaksi): void
    {
        DB::transaction(function () use ($validated, $jenisTransaksi): void {
            $bahanBaku = BahanBaku::query()
                ->lockForUpdate()
                ->findOrFail($validated['bahan_baku_id']);

            $stokSebelum = $this->toHundredths($bahanBaku->stok_sekarang);
            $jumlah = $this->toHundredths($validated['jumlah']);

            if ($jenisTransaksi === 'keluar' && $jumlah > $stokSebelum) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Pengeluaran melebihi sisa stok tersedia.',
                ]);
            }

            $stokSesudah = $stokSebelum + ($jenisTransaksi === 'masuk' ? $jumlah : -$jumlah);

            if ($stokSesudah > self::MAX_STOK_PER_SERATUS) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Hasil penambahan melebihi batas maksimum stok.',
                ]);
            }

            TransaksiPersediaan::create([
                'bahan_baku_id' => $bahanBaku->id,
                'user_id' => auth()->id(),
                'jenis_transaksi' => $jenisTransaksi,
                'kategori_keluar' => $validated['kategori_keluar'] ?? null,
                'jumlah' => $this->formatHundredths($jumlah),
                'stok_sebelum' => $this->formatHundredths($stokSebelum),
                'stok_sesudah' => $this->formatHundredths($stokSesudah),
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $bahanBaku->update(['stok_sekarang' => $this->formatHundredths($stokSesudah)]);
        });
    }

    private function toHundredths(int|float|string $value): int
    {
        return (int) round((float) $value * 100);
    }

    private function formatHundredths(int $value): string
    {
        return number_format($value / 100, 2, '.', '');
    }
}
