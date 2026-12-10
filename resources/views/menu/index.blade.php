<x-app-layout>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-red-700">Katalog Publik</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-stone-900">Kelola Menu</h1>
                <p class="mt-1 text-sm text-stone-600">Tambah menu dan perbarui status ketersediaan yang tampil di halaman utama.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg px-4 text-sm font-semibold text-orange-800 hover:bg-orange-50">
                    ← Kembali ke Dashboard
                </a>
                <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-stone-300 bg-white px-4 text-sm font-semibold text-stone-700 hover:bg-stone-50">
                    Lihat Halaman Utama
                </a>
            </div>
        </div>

        @if (session('status'))
            <div role="status" class="mt-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="mt-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <section aria-labelledby="menu-create-heading" class="mt-6 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <h2 id="menu-create-heading" class="text-lg font-bold text-stone-900">Tambah Menu Baru</h2>
                <p class="mt-1 text-sm text-stone-600">Menu baru langsung tampil sebagai tersedia di katalog publik.</p>
            </div>
            <form method="POST" action="{{ route('menu.store') }}" class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @csrf
                <div class="sm:col-span-2">
                    <label for="nama_menu" class="block text-sm font-medium text-stone-700">Nama menu</label>
                    <input id="nama_menu" name="nama_menu" type="text" maxlength="120" value="{{ old('nama_menu') }}" required
                        class="mt-1 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                </div>
                <div>
                    <label for="kategori" class="block text-sm font-medium text-stone-700">Kategori</label>
                    <select id="kategori" name="kategori" required class="mt-1 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(old('kategori') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="harga" class="block text-sm font-medium text-stone-700">Harga (Rp)</label>
                    <input id="harga" name="harga" type="number" min="0" max="4294967295" step="1" value="{{ old('harga') }}" required
                        class="mt-1 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                </div>
                <div>
                    <label for="harga_varian" class="block text-sm font-medium text-stone-700">Harga varian (opsional)</label>
                    <input id="harga_varian" name="harga_varian" type="number" min="0" max="4294967295" step="1" value="{{ old('harga_varian') }}"
                        class="mt-1 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                </div>
                <div class="sm:col-span-2">
                    <label for="keterangan_varian" class="block text-sm font-medium text-stone-700">Keterangan varian (opsional)</label>
                    <input id="keterangan_varian" name="keterangan_varian" type="text" maxlength="80" value="{{ old('keterangan_varian') }}"
                        class="mt-1 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                </div>
                <div class="flex flex-wrap items-center gap-x-5 gap-y-3 sm:col-span-2 lg:col-span-4">
                    <label class="inline-flex min-h-11 items-center gap-2 text-sm font-medium text-stone-700">
                        <input type="checkbox" name="is_favorit" value="1" @checked(old('is_favorit')) class="rounded border-stone-300 text-red-600 focus:ring-red-500">
                        Tandai sebagai favorit
                    </label>
                    <label class="inline-flex min-h-11 items-center gap-2 text-sm font-medium text-stone-700">
                        <input type="checkbox" name="is_baru" value="1" @checked(old('is_baru')) class="rounded border-stone-300 text-red-600 focus:ring-red-500">
                        Tandai sebagai menu baru
                    </label>
                    <button type="submit" class="min-h-11 rounded-lg bg-red-600 px-5 font-bold text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 sm:ml-auto">
                        + Tambah Menu
                    </button>
                </div>
            </form>
        </section>

        <section aria-labelledby="menu-list-heading" class="mt-8">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <h2 id="menu-list-heading" class="text-xl font-bold text-stone-900">Daftar Menu</h2>
                    <p class="mt-1 text-sm text-stone-600">Gunakan tombol status untuk mengubah ketersediaan dengan satu klik.</p>
                </div>
                <span class="text-sm font-medium text-stone-500">{{ $menus->total() }} menu</span>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($menus as $menu)
                    <article class="flex flex-col gap-4 rounded-xl border border-stone-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-bold text-stone-900">{{ $menu->nama_menu }}</h3>
                                @if ($menu->is_baru)
                                    <span class="rounded-full bg-red-600 px-2 py-0.5 text-[10px] font-extrabold text-white">NEW</span>
                                @endif
                            </div>
                            <p class="mt-1 text-sm text-stone-500">{{ $menu->kategori }} · Rp{{ number_format($menu->harga, 0, ',', '.') }}@if ($menu->harga_varian) / Rp{{ number_format($menu->harga_varian, 0, ',', '.') }}@endif</p>
                        </div>
                        <form method="POST" action="{{ route('menu.status', $menu) }}" class="shrink-0">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="is_tersedia" value="{{ $menu->is_tersedia ? '0' : '1' }}">
                            <button type="submit" @class([
                                'inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg px-4 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-offset-2 sm:w-auto',
                                'bg-green-100 text-green-800 hover:bg-green-200 focus:ring-green-500' => $menu->is_tersedia,
                                'bg-red-100 text-red-800 hover:bg-red-200 focus:ring-red-500' => ! $menu->is_tersedia,
                            ])>
                                <span aria-hidden="true" class="h-2 w-2 rounded-full {{ $menu->is_tersedia ? 'bg-green-600' : 'bg-red-600' }}"></span>
                                {{ $menu->is_tersedia ? 'Tersedia · Tandai Habis' : 'Habis · Aktifkan' }}
                            </button>
                        </form>
                    </article>
                @empty
                    <p class="col-span-full rounded-xl border border-dashed border-stone-300 bg-white px-5 py-10 text-center text-sm text-stone-500">
                        Belum ada menu. Tambahkan menu pertama menggunakan formulir di atas.
                    </p>
                @endforelse
            </div>

            <div class="mt-5">{{ $menus->links() }}</div>
        </section>
    </div>
</x-app-layout>
