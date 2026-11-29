<nav class="border-b border-stone-200 bg-white">
    @php
        $roleLabel = match (auth()->user()->role) {
            'owner' => 'Pemilik Usaha',
            'admin_kasir' => 'Admin / Kasir',
            'koki' => 'Koki',
        };
    @endphp

    <div class="mx-auto flex min-h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('bahan-baku.index') }}" class="text-lg font-bold text-orange-800">Chicken William</a>

        <div class="flex items-center gap-3">
            <div class="hidden text-right sm:block">
                <p class="text-sm font-semibold text-stone-800">{{ auth()->user()->nama }}</p>
                <p class="text-xs text-stone-500">{{ $roleLabel }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="min-h-11 rounded-lg border border-stone-300 px-4 text-sm font-semibold text-stone-700 hover:bg-stone-50 focus:outline-none focus:ring-2 focus:ring-orange-600">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</nav>
