<x-app-layout>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <div>
            <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-semibold text-orange-800 hover:bg-orange-50">← Kembali ke Dashboard</a>
            <p class="text-sm font-semibold text-orange-700">Audit Persediaan</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-stone-900">Riwayat Transaksi</h1>
            <p class="mt-1 text-sm text-stone-600">Perubahan stok terbaru, lengkap dengan stok sebelum dan sesudah transaksi.</p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mt-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="GET" action="{{ route('riwayat-transaksi.index') }}" class="mt-6 grid grid-cols-1 gap-4 rounded-xl border border-stone-200 bg-white p-4 shadow-sm sm:grid-cols-2 sm:p-5 lg:grid-cols-5">
            <div>
                <label for="tanggal_mulai" class="block text-sm font-medium text-stone-700">Dari tanggal</label>
                <input id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ request('tanggal_mulai') }}" class="mt-1 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
            </div>
            <div>
                <label for="tanggal_selesai" class="block text-sm font-medium text-stone-700">Sampai tanggal</label>
                <input id="tanggal_selesai" name="tanggal_selesai" type="date" value="{{ request('tanggal_selesai') }}" class="mt-1 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
            </div>
            <div>
                <label for="bahan_baku_id" class="block text-sm font-medium text-stone-700">Bahan baku</label>
                <select id="bahan_baku_id" name="bahan_baku_id" class="mt-1 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
                    <option value="">Semua bahan</option>
                    @foreach ($bahanBaku as $bahan)
                        <option value="{{ $bahan->id }}" @selected(request('bahan_baku_id') == $bahan->id)>{{ $bahan->nama_bahan }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="jenis" class="block text-sm font-medium text-stone-700">Jenis transaksi</label>
                <select id="jenis" name="jenis" class="mt-1 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
                    <option value="">Semua jenis</option>
                    <option value="masuk" @selected(request('jenis') === 'masuk')>Masuk</option>
                    <option value="keluar" @selected(request('jenis') === 'keluar')>Keluar</option>
                </select>
            </div>
            <div>
                <label for="kategori" class="block text-sm font-medium text-stone-700">Kategori</label>
                <select id="kategori" name="kategori" class="mt-1 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
                    <option value="">Semua kategori</option>
                    @foreach ($kategoriTransaksi as $kategori)
                        <option value="{{ $kategori }}" @selected(request('kategori') === $kategori)>{{ $kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-2 sm:col-span-2 lg:col-span-5 sm:flex-row sm:justify-end">
                <a href="{{ route('riwayat-transaksi.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-stone-300 px-4 font-semibold text-stone-700 hover:bg-stone-50">
                    Hapus Filter
                </a>
                <button type="submit" class="min-h-11 rounded-lg bg-orange-700 px-5 font-semibold text-white hover:bg-orange-800 focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2">
                    Terapkan Filter
                </button>
            </div>
        </form>

        <div class="mt-5 text-sm text-stone-600">
            Menampilkan {{ $transaksi->firstItem() ?? 0 }}–{{ $transaksi->lastItem() ?? 0 }} dari {{ $transaksi->total() }} transaksi
        </div>

        <div class="mt-3 hidden overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm md:block">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left text-sm">
                    <thead class="bg-stone-100 text-xs uppercase tracking-wide text-stone-600">
                        <tr>
                            <th scope="col" class="px-4 py-4">Tanggal &amp; Jam</th>
                            <th scope="col" class="px-4 py-4">Nama Bahan</th>
                            <th scope="col" class="px-4 py-4">Jenis</th>
                            <th scope="col" class="px-4 py-4">Kategori</th>
                            <th scope="col" class="px-4 py-4">Jumlah</th>
                            <th scope="col" class="px-4 py-4">Stok Sebelum → Sesudah</th>
                            <th scope="col" class="px-4 py-4">Nama Pencatat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($transaksi as $catatan)
                            @php
                                $kategori = $catatan->jenis_transaksi === 'masuk'
                                    ? 'Lainnya'
                                    : match ($catatan->kategori_keluar) {
                                        'Pesanan Pelanggan' => 'Pesanan',
                                        'Compliment' => 'Compliment',
                                        default => 'Lainnya',
                                    };
                            @endphp
                            <tr>
                                <td class="whitespace-nowrap px-4 py-4 text-stone-600">{{ $catatan->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-4 font-semibold text-stone-900">{{ $catatan->bahanBaku->nama_bahan }}</td>
                                <td class="px-4 py-4">
                                    <span @class([
                                        'rounded-full px-2.5 py-1 text-xs font-bold',
                                        'bg-green-100 text-green-800' => $catatan->jenis_transaksi === 'masuk',
                                        'bg-red-100 text-red-800' => $catatan->jenis_transaksi === 'keluar',
                                    ])>{{ ucfirst($catatan->jenis_transaksi) }}</span>
                                </td>
                                <td class="px-4 py-4 text-stone-600">{{ $kategori }}</td>
                                <td class="whitespace-nowrap px-4 py-4 font-medium text-stone-900">{{ number_format((float) $catatan->jumlah, 2, ',', '.') }} {{ $catatan->bahanBaku->satuan }}</td>
                                <td class="whitespace-nowrap px-4 py-4 text-stone-600">
                                    {{ number_format((float) $catatan->stok_sebelum, 2, ',', '.') }}
                                    <span aria-label="menjadi" class="px-1 text-stone-400">→</span>
                                    {{ number_format((float) $catatan->stok_sesudah, 2, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 text-stone-600">{{ $catatan->user->nama }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center text-stone-500">Belum ada transaksi yang sesuai dengan filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3 divide-y divide-stone-100 overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm md:hidden">
            @forelse ($transaksi as $catatan)
                @php
                    $kategori = $catatan->jenis_transaksi === 'masuk'
                        ? 'Lainnya'
                        : match ($catatan->kategori_keluar) {
                            'Pesanan Pelanggan' => 'Pesanan',
                            'Compliment' => 'Compliment',
                            default => 'Lainnya',
                        };
                @endphp
                <article class="p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="font-semibold text-stone-900">{{ $catatan->bahanBaku->nama_bahan }}</h2>
                            <p class="mt-1 text-xs text-stone-500">{{ $catatan->created_at->format('d/m/Y H:i') }} · {{ $catatan->user->nama }}</p>
                        </div>
                        <span @class([
                            'shrink-0 rounded-full px-2.5 py-1 text-xs font-bold',
                            'bg-green-100 text-green-800' => $catatan->jenis_transaksi === 'masuk',
                            'bg-red-100 text-red-800' => $catatan->jenis_transaksi === 'keluar',
                        ])>{{ ucfirst($catatan->jenis_transaksi) }}</span>
                    </div>
                    <dl class="mt-3 grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <dt class="text-stone-500">Kategori</dt>
                            <dd class="mt-1 font-medium text-stone-800">{{ $kategori }}</dd>
                        </div>
                        <div>
                            <dt class="text-stone-500">Jumlah</dt>
                            <dd class="mt-1 font-medium text-stone-800">{{ number_format((float) $catatan->jumlah, 2, ',', '.') }} {{ $catatan->bahanBaku->satuan }}</dd>
                        </div>
                        <div class="col-span-2">
                            <dt class="text-stone-500">Stok Sebelum → Sesudah</dt>
                            <dd class="mt-1 font-semibold text-stone-800">
                                {{ number_format((float) $catatan->stok_sebelum, 2, ',', '.') }}
                                <span aria-label="menjadi" class="px-1 text-stone-400">→</span>
                                {{ number_format((float) $catatan->stok_sesudah, 2, ',', '.') }}
                                {{ $catatan->bahanBaku->satuan }}
                            </dd>
                        </div>
                    </dl>
                </article>
            @empty
                <p class="px-4 py-12 text-center text-sm text-stone-500">Belum ada transaksi yang sesuai dengan filter.</p>
            @endforelse
        </div>

        <div class="mt-5">{{ $transaksi->links() }}</div>
    </div>
</x-app-layout>
