<nav class="border-b border-stone-200 bg-white">
    @php
        $roleLabel = match (auth()->user()->role) {
            'owner' => 'Pemilik Usaha',
            'admin_kasir' => 'Admin / Kasir',
            'koki' => 'Koki',
        };
        $bottomNavColumns = match (auth()->user()->role) {
            'owner' => 'grid-cols-5',
            'admin_kasir' => 'grid-cols-5',
            'koki' => 'grid-cols-3',
        };
    @endphp

    <div class="mx-auto flex min-h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 shrink-0 items-center gap-2 text-base font-bold text-orange-800 sm:text-lg">
            <img src="{{ asset('images/chicken-william-logo.jpg') }}" alt="" class="h-10 w-10 rounded-lg object-contain">
            <span>Chicken William</span>
        </a>

        <div class="flex items-center gap-3">
            <div class="hidden items-center gap-1 xl:flex">
                <a href="{{ route('dashboard') }}" @class([
                    'inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-semibold hover:bg-orange-50',
                    'text-orange-800' => request()->routeIs('dashboard'),
                    'text-stone-600' => ! request()->routeIs('dashboard'),
                ]) @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                    Dashboard
                </a>
                <a href="{{ route('bahan-baku.index') }}" @class([
                    'inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-semibold hover:bg-orange-50',
                    'text-orange-800' => request()->routeIs('bahan-baku.*'),
                    'text-stone-600' => ! request()->routeIs('bahan-baku.*'),
                ]) @if (request()->routeIs('bahan-baku.*')) aria-current="page" @endif>
                    Data Bahan
                </a>
                <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-semibold text-stone-600 hover:bg-orange-50 hover:text-orange-800">
                    Halaman Utama
                </a>
                @if (in_array(auth()->user()->role, ['owner', 'admin_kasir'], true))
                    <a href="{{ route('riwayat-transaksi.index') }}" @class([
                        'inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-semibold hover:bg-orange-50',
                        'text-orange-800' => request()->routeIs('riwayat-transaksi.*'),
                        'text-stone-600' => ! request()->routeIs('riwayat-transaksi.*'),
                    ]) @if (request()->routeIs('riwayat-transaksi.*')) aria-current="page" @endif>
                        Riwayat
                    </a>
                    <a href="{{ route('menu.index') }}" @class([
                        'inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-semibold hover:bg-orange-50',
                        'text-orange-800' => request()->routeIs('menu.*'),
                        'text-stone-600' => ! request()->routeIs('menu.*'),
                    ]) @if (request()->routeIs('menu.*')) aria-current="page" @endif>
                        Kelola Menu
                    </a>
                @endif
            </div>
            <div class="hidden text-right xl:block">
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

@auth
    <nav aria-label="Navigasi utama" class="fixed inset-x-0 bottom-0 z-40 border-t border-stone-200 bg-white shadow-[0_-4px_16px_rgba(28,25,23,0.08)] xl:hidden">
        <div class="mx-auto grid max-w-2xl {{ $bottomNavColumns }} px-1 pb-[env(safe-area-inset-bottom)] sm:px-2">
            <a href="{{ route('dashboard') }}" @class([
                'flex min-h-16 flex-col items-center justify-center gap-1 whitespace-nowrap text-[10px] font-semibold sm:text-xs',
                'text-orange-800' => request()->routeIs('dashboard'),
                'text-stone-500' => ! request()->routeIs('dashboard'),
            ]) @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m3 10 9-7 9 7M5 9v11h14V9M9 20v-6h6v6" />
                </svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('bahan-baku.index') }}" @class([
                'flex min-h-16 flex-col items-center justify-center gap-1 whitespace-nowrap text-[10px] font-semibold sm:text-xs',
                'text-orange-800' => request()->routeIs('bahan-baku.*'),
                'text-stone-500' => ! request()->routeIs('bahan-baku.*'),
            ]) @if (request()->routeIs('bahan-baku.*')) aria-current="page" @endif>
                <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 5h16v14H4zM8 9h8M8 13h8M8 17h3" />
                </svg>
                <span>Bahan</span>
            </a>
            <a href="{{ route('home') }}" class="flex min-h-16 flex-col items-center justify-center gap-1 whitespace-nowrap text-[10px] font-semibold text-stone-500 hover:text-orange-800 sm:text-xs">
                <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 11h18M5 11v9h14v-9M8 20v-5h8v5M7 7h10M9 4h6" />
                </svg>
                <span>Menu</span>
            </a>
            @if (in_array(auth()->user()->role, ['owner', 'admin_kasir'], true))
                <a href="{{ route('riwayat-transaksi.index') }}" @class([
                    'flex min-h-16 flex-col items-center justify-center gap-1 whitespace-nowrap text-[10px] font-semibold sm:text-xs',
                    'text-orange-800' => request()->routeIs('riwayat-transaksi.*'),
                    'text-stone-500' => ! request()->routeIs('riwayat-transaksi.*'),
                ]) @if (request()->routeIs('riwayat-transaksi.*')) aria-current="page" @endif>
                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                    <span>Riwayat</span>
                </a>
                <a href="{{ route('menu.index') }}" @class([
                    'flex min-h-16 flex-col items-center justify-center gap-1 whitespace-nowrap text-[10px] font-semibold sm:text-xs',
                    'text-orange-800' => request()->routeIs('menu.*'),
                    'text-stone-500' => ! request()->routeIs('menu.*'),
                ]) @if (request()->routeIs('menu.*')) aria-current="page" @endif>
                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 5h16v14H4zM8 9h8M8 13h8M8 17h3" />
                    </svg>
                    <span>Kelola</span>
                </a>
            @endif
        </div>
    </nav>
@endauth
