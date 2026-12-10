<x-app-layout>
    <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-semibold text-orange-800 hover:bg-orange-50">← Kembali ke Dashboard</a>
                <p class="text-sm font-semibold text-orange-700">Transaksi Persediaan</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-stone-900">Catat Pergerakan Stok</h1>
                <p class="mt-1 text-sm text-stone-600">Periksa sisa stok sebelum menyimpan transaksi bahan baku.</p>
            </div>
        </div>

        @if (session('status'))
            <div role="status" class="mt-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="mt-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <nav aria-label="Pilih jenis transaksi" class="mt-6 grid grid-cols-2 gap-3">
            <a href="{{ route('transaksi-persediaan.index', ['jenis' => 'masuk']) }}" @class([
                'inline-flex min-h-11 items-center justify-center rounded-lg border px-4 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2',
                'border-orange-700 bg-orange-700 text-white' => $jenis === 'masuk',
                'border-stone-300 bg-white text-stone-700 hover:bg-orange-50' => $jenis !== 'masuk',
            ]) @if ($jenis === 'masuk') aria-current="page" @endif>
                + Bahan Masuk
            </a>
            <a href="{{ route('transaksi-persediaan.index', ['jenis' => 'keluar']) }}" @class([
                'inline-flex min-h-11 items-center justify-center rounded-lg border px-4 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2',
                'border-orange-700 bg-orange-700 text-white' => $jenis === 'keluar',
                'border-stone-300 bg-white text-stone-700 hover:bg-orange-50' => $jenis !== 'keluar',
            ]) @if ($jenis === 'keluar') aria-current="page" @endif>
                - Bahan Keluar
            </a>
        </nav>

        <div class="mt-5">
            @if ($jenis === 'masuk')
                <section id="masuk" class="mx-auto max-w-xl rounded-xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
                    <div>
                        <h2 class="text-lg font-bold text-stone-900">Catat Bahan Masuk</h2>
                        <p class="mt-1 text-sm text-stone-600">Tambahkan stok dari pembelian atau penerimaan bahan.</p>
                    </div>

                    <form method="POST" action="{{ route('transaksi-persediaan.masuk', ['jenis' => 'masuk']) }}" class="mt-5 flex flex-col gap-5">
                        @csrf

                        <div>
                            <label for="bahan-baku-masuk" class="block text-sm font-medium text-stone-700">Bahan Baku</label>
                            <select id="bahan-baku-masuk" name="bahan_baku_id" required data-stock-select data-stock-output="sisa-stok-masuk"
                                class="mt-2 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
                                <option value="">Pilih bahan baku</option>
                                @foreach ($bahanBaku as $bahan)
                                    <option value="{{ $bahan->id }}" data-stock="{{ $bahan->stok_sekarang }}" data-unit="{{ $bahan->satuan }}" @selected(old('bahan_baku_id') == $bahan->id)>
                                        {{ $bahan->nama_bahan }}
                                    </option>
                                @endforeach
                            </select>
                            <p id="sisa-stok-masuk" aria-live="polite" class="mt-2 text-sm font-medium text-orange-800">Pilih bahan baku untuk melihat sisa stok.</p>
                            <x-input-error :messages="$errors->get('bahan_baku_id')" class="mt-2" />
                        </div>

                        <div>
                            <label for="jumlah-masuk" class="block text-sm font-medium text-stone-700">Jumlah</label>
                            <input id="jumlah-masuk" name="jumlah" type="number" min="0.01" max="9999999999.99" step="0.01" value="{{ old('jumlah') }}" required
                                class="mt-2 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
                            <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
                        </div>

                        <div>
                            <label for="keterangan-masuk" class="block text-sm font-medium text-stone-700">Keterangan <span class="font-normal text-stone-500">(opsional)</span></label>
                            <textarea id="keterangan-masuk" name="keterangan" rows="2" maxlength="5000"
                                class="mt-2 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">{{ old('keterangan') }}</textarea>
                            <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                        </div>

                        <button type="submit" class="min-h-14 w-full rounded-lg bg-orange-700 px-5 text-lg font-bold text-white hover:bg-orange-800 focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2">
                            Simpan Bahan Masuk
                        </button>
                    </form>
                </section>
            @else
                <section id="keluar" class="mx-auto max-w-xl rounded-xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
                    <div>
                        <h2 class="text-lg font-bold text-stone-900">Catat Bahan Keluar</h2>
                        <p class="mt-1 text-sm text-stone-600">Stok tidak dapat dikeluarkan melebihi jumlah tersedia.</p>
                    </div>

                    <form method="POST" action="{{ route('transaksi-persediaan.keluar', ['jenis' => 'keluar']) }}" class="mt-5 flex flex-col gap-5">
                        @csrf

                        <div>
                            <label for="bahan-baku-keluar" class="block text-sm font-medium text-stone-700">Bahan Baku</label>
                            <select id="bahan-baku-keluar" name="bahan_baku_id" required data-stock-select data-stock-output="sisa-stok-keluar"
                                class="mt-2 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
                                <option value="">Pilih bahan baku</option>
                                @foreach ($bahanBaku as $bahan)
                                    <option value="{{ $bahan->id }}" data-stock="{{ $bahan->stok_sekarang }}" data-unit="{{ $bahan->satuan }}" @selected(old('bahan_baku_id') == $bahan->id)>
                                        {{ $bahan->nama_bahan }}
                                    </option>
                                @endforeach
                            </select>
                            <p id="sisa-stok-keluar" aria-live="polite" class="mt-2 text-sm font-medium text-orange-800">Pilih bahan baku untuk melihat sisa stok.</p>
                            <x-input-error :messages="$errors->get('bahan_baku_id')" class="mt-2" />
                        </div>

                        <div>
                            <label for="kategori-keluar" class="block text-sm font-medium text-stone-700">Kategori Pengeluaran</label>
                            <select id="kategori-keluar" name="kategori_keluar" required
                                class="mt-2 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
                                <option value="">Pilih kategori</option>
                                @foreach ($kategoriKeluar as $kategori)
                                    <option value="{{ $kategori }}" @selected(old('kategori_keluar') === $kategori)>{{ $kategori }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('kategori_keluar')" class="mt-2" />
                        </div>

                        <div>
                            <label for="jumlah-keluar" class="block text-sm font-medium text-stone-700">Jumlah</label>
                            <input id="jumlah-keluar" name="jumlah" type="number" min="0.01" max="9999999999.99" step="0.01" value="{{ old('jumlah') }}" required
                                class="mt-2 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
                            <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
                        </div>

                        <div>
                            <label for="keterangan-keluar" class="block text-sm font-medium text-stone-700">Keterangan <span class="font-normal text-stone-500">(opsional)</span></label>
                            <textarea id="keterangan-keluar" name="keterangan" rows="2" maxlength="5000"
                                class="mt-2 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">{{ old('keterangan') }}</textarea>
                            <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                        </div>

                        <button type="submit" class="min-h-14 w-full rounded-lg bg-red-700 px-5 text-lg font-bold text-white hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2">
                            Simpan Bahan Keluar
                        </button>
                    </form>
                </section>
            @endif
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-stock-select]').forEach((select) => {
            const output = document.getElementById(select.dataset.stockOutput);

            const updateStock = () => {
                const option = select.selectedOptions[0];

                if (!select.value) {
                    output.textContent = 'Pilih bahan baku untuk melihat sisa stok.';

                    return;
                }

                const stock = Number(option.dataset.stock).toLocaleString('id-ID', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });

                output.textContent = `Sisa stok terkini: ${stock} ${option.dataset.unit}`;
            };

            select.addEventListener('change', updateStock);
            updateStock();
        });
    </script>
</x-app-layout>
