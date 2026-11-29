<form method="POST" action="{{ $action }}" class="space-y-5">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="nama_bahan" class="block text-sm font-medium text-stone-700">Nama Bahan</label>
        <input id="nama_bahan" name="nama_bahan" type="text" value="{{ old('nama_bahan', $bahanBaku?->nama_bahan) }}" required maxlength="255" autofocus
            class="mt-2 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
        <x-input-error :messages="$errors->get('nama_bahan')" class="mt-2" />
    </div>

    <div>
        <label for="satuan" class="block text-sm font-medium text-stone-700">Satuan</label>
        <input id="satuan" name="satuan" type="text" value="{{ old('satuan', $bahanBaku?->satuan) }}" required maxlength="30" placeholder="Contoh: kg, liter, pcs"
            class="mt-2 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
        <x-input-error :messages="$errors->get('satuan')" class="mt-2" />
    </div>

    <div>
        <label for="stok_awal" class="block text-sm font-medium text-stone-700">Stok Awal</label>
        <input id="stok_awal" name="stok_awal" type="number" min="0" step="0.01" value="{{ old('stok_awal', $bahanBaku?->stok_awal) }}" required
            class="mt-2 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
        <p class="mt-1 text-xs text-stone-500">
            @if ($bahanBaku)
                Perubahan Stok Awal tidak mengubah Stok Sekarang.
            @else
                Stok saat ini akan dimulai dari nilai ini ketika bahan ditambahkan.
            @endif
        </p>
        <x-input-error :messages="$errors->get('stok_awal')" class="mt-2" />
    </div>

    <div>
        <label for="batas_minimum" class="block text-sm font-medium text-stone-700">Batas Minimum</label>
        <input id="batas_minimum" name="batas_minimum" type="number" min="0" step="0.01" value="{{ old('batas_minimum', $bahanBaku?->batas_minimum) }}" required
            class="mt-2 min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
        <x-input-error :messages="$errors->get('batas_minimum')" class="mt-2" />
    </div>

    <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
        <a href="{{ route('bahan-baku.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-stone-300 px-5 font-semibold text-stone-700 hover:bg-stone-50">Batal</a>
        <button type="submit" class="min-h-11 rounded-lg bg-orange-700 px-5 font-semibold text-white hover:bg-orange-800 focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2">Simpan Bahan</button>
    </div>
</form>
