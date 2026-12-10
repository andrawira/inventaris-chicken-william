<x-app-layout>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-semibold text-orange-800 hover:bg-orange-50">← Kembali ke Dashboard</a>
                <p class="text-sm font-semibold text-orange-700">Inventaris</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-stone-900">Data Bahan Baku</h1>
                <p class="mt-1 text-sm text-stone-600">Lihat ketersediaan bahan dan kelola batas minimum stok.</p>
            </div>
            @if (auth()->user()->role === 'admin_kasir')
                <a href="{{ route('bahan-baku.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-orange-700 px-5 font-semibold text-white hover:bg-orange-800 focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2">
                    + Tambah Bahan
                </a>
            @endif
        </div>

        @if (session('status'))
            <div role="status" class="mt-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div role="alert" class="mt-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="mt-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="GET" action="{{ route('bahan-baku.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
            <label for="cari" class="sr-only">Cari nama bahan baku</label>
            <input id="cari" name="cari" type="search" value="{{ request('cari') }}" placeholder="Cari nama bahan baku..."
                class="min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600 sm:max-w-md">
            <button type="submit" class="min-h-11 rounded-lg border border-stone-300 bg-white px-5 font-semibold text-stone-700 hover:bg-stone-100">
                Cari
            </button>
            @if (request()->filled('cari'))
                <a href="{{ route('bahan-baku.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg px-4 font-medium text-stone-600 hover:bg-stone-100">Hapus pencarian</a>
            @endif
        </form>

        <div class="mt-6 overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-stone-100 text-xs uppercase tracking-wide text-stone-600">
                        <tr>
                            <th scope="col" class="px-5 py-4">Nama Bahan</th>
                            <th scope="col" class="px-5 py-4">Satuan</th>
                            <th scope="col" class="px-5 py-4">Stok Awal</th>
                            <th scope="col" class="px-5 py-4">Stok Sekarang</th>
                            <th scope="col" class="px-5 py-4">Batas Minimum</th>
                            @if (auth()->user()->role === 'admin_kasir')
                                <th scope="col" class="px-5 py-4">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($bahanBaku as $bahan)
                            <tr>
                                <td class="px-5 py-4 font-semibold text-stone-900">{{ $bahan->nama_bahan }}</td>
                                <td class="px-5 py-4 text-stone-600">{{ $bahan->satuan }}</td>
                                <td class="px-5 py-4 text-stone-600">{{ number_format((float) $bahan->stok_awal, 2, ',', '.') }}</td>
                                <td class="px-5 py-4 font-semibold text-stone-900">{{ number_format((float) $bahan->stok_sekarang, 2, ',', '.') }}</td>
                                <td class="px-5 py-4 text-stone-600">
                                    @if (auth()->user()->role === 'owner')
                                        <form method="POST" action="{{ route('bahan-baku.update-minimum', $bahan) }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input aria-label="Batas minimum {{ $bahan->nama_bahan }}" name="batas_minimum" type="number" min="0" step="0.01" value="{{ $bahan->batas_minimum }}" required class="min-h-11 w-24 rounded-md border-stone-300 text-sm focus:border-orange-600 focus:ring-orange-600">
                                            <button class="min-h-11 rounded-md border border-stone-300 px-3 font-medium text-stone-700 hover:bg-stone-100">Simpan</button>
                                        </form>
                                    @else
                                        {{ number_format((float) $bahan->batas_minimum, 2, ',', '.') }}
                                    @endif
                                </td>
                                @if (auth()->user()->role === 'admin_kasir')
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('bahan-baku.edit', $bahan) }}" class="inline-flex min-h-11 items-center rounded-md px-3 font-semibold text-orange-800 hover:bg-orange-50">Ubah</a>
                                            <form method="POST" action="{{ route('bahan-baku.destroy', $bahan) }}" onsubmit="return confirm('Hapus bahan baku ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="min-h-11 rounded-md px-3 font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role === 'admin_kasir' ? 6 : 5 }}" class="px-5 py-10 text-center text-stone-500">Bahan baku tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-stone-100 md:hidden">
                @forelse ($bahanBaku as $bahan)
                    <article class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="font-semibold text-stone-900">{{ $bahan->nama_bahan }}</h2>
                            <span class="rounded-full bg-stone-100 px-2.5 py-1 text-xs font-medium text-stone-600">{{ $bahan->satuan }}</span>
                        </div>
                        <dl class="mt-3 grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <dt class="text-stone-500">Stok Awal</dt>
                                <dd class="mt-1 font-medium">{{ number_format((float) $bahan->stok_awal, 2, ',', '.') }}</dd>
                            </div>
                            <div>
                                <dt class="text-stone-500">Stok Sekarang</dt>
                                <dd class="mt-1 font-semibold">{{ number_format((float) $bahan->stok_sekarang, 2, ',', '.') }} {{ $bahan->satuan }}</dd>
                            </div>
                        </dl>

                        @if (auth()->user()->role === 'owner')
                            <form method="POST" action="{{ route('bahan-baku.update-minimum', $bahan) }}" class="mt-4 flex items-end gap-2">
                                @csrf
                                @method('PATCH')
                                <div class="flex-1">
                                    <label for="minimum-{{ $bahan->id }}" class="block text-sm text-stone-600">Batas Minimum</label>
                                    <input id="minimum-{{ $bahan->id }}" name="batas_minimum" type="number" min="0" step="0.01" value="{{ $bahan->batas_minimum }}" required class="mt-1 min-h-11 w-full rounded-md border-stone-300 text-sm focus:border-orange-600 focus:ring-orange-600">
                                </div>
                                <button class="min-h-11 rounded-md border border-stone-300 px-4 font-medium text-stone-700 hover:bg-stone-100">Simpan</button>
                            </form>
                        @else
                            <p class="mt-3 text-sm text-stone-600">Batas Minimum: <span class="font-medium text-stone-800">{{ number_format((float) $bahan->batas_minimum, 2, ',', '.') }} {{ $bahan->satuan }}</span></p>
                        @endif

                        @if (auth()->user()->role === 'admin_kasir')
                            <div class="mt-4 flex gap-2 border-t border-stone-100 pt-3">
                                <a href="{{ route('bahan-baku.edit', $bahan) }}" class="inline-flex min-h-11 flex-1 items-center justify-center rounded-lg border border-stone-300 font-semibold text-orange-800">Ubah</a>
                                <form method="POST" action="{{ route('bahan-baku.destroy', $bahan) }}" class="flex-1" onsubmit="return confirm('Hapus bahan baku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="min-h-11 w-full rounded-lg border border-red-200 font-semibold text-red-700">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </article>
                @empty
                    <p class="px-4 py-10 text-center text-sm text-stone-500">Bahan baku tidak ditemukan.</p>
                @endforelse
            </div>
        </div>

        <div class="mt-5">{{ $bahanBaku->links() }}</div>
    </div>
</x-app-layout>
