<x-app-layout>
    <div class="mx-auto max-w-2xl px-4 py-6 sm:px-6 sm:py-8">
        <a href="{{ route('bahan-baku.index') }}" class="inline-flex min-h-11 items-center text-sm font-medium text-orange-800 hover:underline">← Kembali ke Data Bahan Baku</a>
        <h1 class="mt-4 text-2xl font-bold text-stone-900">Ubah Bahan Baku</h1>
        <p class="mt-1 text-sm text-stone-600">Perbarui informasi {{ $bahanBaku->nama_bahan }}.</p>

        <div class="mt-6 rounded-xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            @include('bahan-baku._form', [
                'action' => route('bahan-baku.update', $bahanBaku),
                'method' => 'PUT',
                'bahanBaku' => $bahanBaku,
            ])
        </div>
    </div>
</x-app-layout>
