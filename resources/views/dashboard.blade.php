<x-app-layout>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-orange-700">Inventaris Chicken William</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-stone-900">Dashboard Pemantauan Stok</h1>
                <p class="mt-1 max-w-2xl text-sm text-stone-600">{{ $pesanPeran }}</p>
            </div>
            @if (auth()->user()->role === 'admin_kasir')
                <div class="grid grid-cols-2 gap-2 sm:flex">
                    <a href="{{ route('transaksi-persediaan.index', ['jenis' => 'masuk']) }}" class="inline-flex min-h-12 items-center justify-center rounded-lg bg-orange-700 px-4 text-sm font-bold text-white hover:bg-orange-800 focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2">
                        + Bahan Masuk
                    </a>
                    <a href="{{ route('transaksi-persediaan.index', ['jenis' => 'keluar']) }}" class="inline-flex min-h-12 items-center justify-center rounded-lg border border-orange-700 bg-white px-4 text-sm font-bold text-orange-800 hover:bg-orange-50 focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2">
                        - Bahan Keluar
                    </a>
                </div>
            @endif
        </div>

        <section aria-labelledby="stock-alert-heading" class="mt-6 overflow-hidden rounded-xl border {{ $jumlahStokAlert > 0 ? 'border-amber-300 bg-amber-50' : 'border-green-200 bg-green-50' }} shadow-sm">
            <div class="flex flex-col gap-2 border-b {{ $jumlahStokAlert > 0 ? 'border-amber-200' : 'border-green-200' }} px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider {{ $jumlahStokAlert > 0 ? 'text-amber-800' : 'text-green-800' }}">Prioritas Hari Ini</p>
                    <h2 id="stock-alert-heading" class="mt-1 text-lg font-bold {{ $jumlahStokAlert > 0 ? 'text-amber-950' : 'text-green-950' }}">Stock Alert</h2>
                </div>
                <span class="inline-flex w-fit items-center rounded-full {{ $jumlahStokAlert > 0 ? 'bg-amber-200 text-amber-950' : 'bg-green-200 text-green-900' }} px-3 py-1 text-sm font-bold">
                    {{ $jumlahStokAlert }} bahan perlu perhatian
                </span>
            </div>

            @if ($stokAlert->isNotEmpty())
                <ul class="divide-y {{ $jumlahStokAlert > 0 ? 'divide-amber-200' : 'divide-green-200' }}">
                    @foreach ($stokAlert as $bahan)
                        @php
                            $habis = (float) $bahan->stok_sekarang <= 0;
                            $selisih = (float) $bahan->batas_minimum - (float) $bahan->stok_sekarang;
                        @endphp
                        <li class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                            <div class="flex items-start gap-3">
                                <span @class([
                                    'mt-0.5 inline-flex shrink-0 rounded-full px-3 py-1 text-xs font-bold',
                                    'bg-red-100 text-red-800' => $habis,
                                    'bg-amber-200 text-amber-900' => ! $habis,
                                ])>
                                    {{ $habis ? 'Habis' : 'Menipis' }}
                                </span>
                                <div>
                                    <h3 class="font-semibold text-stone-900">{{ $bahan->nama_bahan }}</h3>
                                    <p class="mt-1 text-sm text-stone-600">
                                        Stok {{ number_format((float) $bahan->stok_sekarang, 2, ',', '.') }} {{ $bahan->satuan }}
                                        <span aria-hidden="true">·</span>
                                        Batas minimum {{ number_format((float) $bahan->batas_minimum, 2, ',', '.') }} {{ $bahan->satuan }}
                                    </p>
                                </div>
                            </div>
                            <p class="text-sm font-semibold text-stone-800 sm:text-right">
                                Kurang {{ number_format($selisih, 2, ',', '.') }} {{ $bahan->satuan }} untuk mencapai batas minimum
                            </p>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="px-5 py-5 text-sm font-medium text-green-900 sm:px-6">Semua stok berada di atas batas minimum.</p>
            @endif
        </section>

        <section aria-label="Ringkasan inventaris" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <article class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-600">Total Jenis Bahan Baku</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-stone-900" aria-label="Jumlah jenis bahan baku">{{ number_format($jumlahBahanBaku, 0, ',', '.') }}</p>
                <p class="mt-1 text-sm text-stone-500">Jenis bahan terdaftar</p>
            </article>
            <article class="rounded-xl border border-amber-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-600">Bahan Menipis / Habis</p>
                <p class="mt-2 text-3xl font-bold tracking-tight {{ $jumlahStokAlert > 0 ? 'text-amber-700' : 'text-stone-900' }}" aria-label="Jumlah bahan menipis atau habis">{{ number_format($jumlahStokAlert, 0, ',', '.') }}</p>
                <p class="mt-1 text-sm text-stone-500">Stok sama dengan atau di bawah minimum</p>
            </article>
            <article class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-600">Transaksi Hari Ini</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-stone-900" aria-label="Jumlah transaksi hari ini">{{ number_format($jumlahTransaksiHariIni, 0, ',', '.') }}</p>
                <p class="mt-1 text-sm text-stone-500">Perubahan stok tercatat hari ini</p>
            </article>
        </section>

        <div class="mt-6 flex flex-col gap-3 rounded-xl border border-stone-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h2 class="font-bold text-stone-900">Perlu melihat semua bahan?</h2>
                <p class="mt-1 text-sm text-stone-600">Buka daftar stok, batas minimum, dan satuan bahan baku.</p>
            </div>
            <a href="{{ route('bahan-baku.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-stone-300 px-4 font-semibold text-stone-700 hover:bg-stone-50 focus:outline-none focus:ring-2 focus:ring-orange-600">
                Lihat Data Bahan
            </a>
        </div>
    </div>
</x-app-layout>
