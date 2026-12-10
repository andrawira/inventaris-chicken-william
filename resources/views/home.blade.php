<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Chicken William — the best boneless chicken in town. Pesan melalui WhatsApp, GoFood, GrabFood, atau ShopeeFood.">
        <title>Chicken William — The Best Boneless Chicken In Town</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-stone-50 font-sans antialiased text-stone-900">
        <header class="sticky top-0 z-50 border-b border-stone-200 bg-white/95 shadow-sm backdrop-blur">
            <div class="mx-auto flex min-h-20 max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3" aria-label="Chicken William, halaman utama">
                    <img src="{{ asset('images/chicken-william-logo.jpg') }}" alt="" class="h-10 w-10 shrink-0 rounded-lg object-contain sm:h-12 sm:w-12">
                    <span class="min-w-0">
                        <span class="block truncate text-xs font-extrabold tracking-[0.08em] text-red-700 sm:text-base sm:tracking-[0.12em]">CHICKEN WILLIAM</span>
                        <span class="block truncate text-[8px] font-medium tracking-wide text-stone-500 sm:text-xs">The Best Boneless Chicken In Town</span>
                    </span>
                </a>

                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    <a href="#menu" class="hidden min-h-11 items-center rounded-lg px-3 text-sm font-semibold text-stone-700 hover:bg-stone-100 sm:inline-flex">
                        Lihat Menu
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-red-600 px-4 text-sm font-bold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 sm:px-5">
                            Login
                        </a>
                    @endguest
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-red-600 px-3 text-xs font-bold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 sm:px-5 sm:text-sm">
                            Dashboard Inventaris
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <main>
            <section class="relative isolate overflow-hidden bg-red-700 text-white">
                <div aria-hidden="true" class="absolute -right-24 -top-32 h-96 w-96 rounded-full border-[40px] border-white/10"></div>
                <div aria-hidden="true" class="absolute -bottom-36 left-1/3 h-72 w-72 rounded-full bg-amber-400/20 blur-3xl"></div>
                <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-[1.15fr_0.85fr] lg:items-center lg:px-8 lg:py-20">
                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.16em] text-amber-100">
                            <span class="h-2 w-2 rounded-full bg-amber-300"></span>
                            Chicken William
                        </span>
                        <h1 class="mt-5 max-w-2xl text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-6xl">
                            The Best Boneless Chicken <span class="text-amber-300">In Town.</span>
                        </h1>
                        <p class="mt-4 max-w-xl text-base leading-7 text-red-50 sm:text-lg">
                            Sajian ayam boneless dan menu favorit yang siap menemani waktu makanmu.
                        </p>

                        <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                            <a href="https://wa.me/6282110009878" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-lg bg-amber-400 px-5 font-bold text-red-950 shadow-lg transition hover:bg-amber-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-red-700">
                                <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12.04 2a9.93 9.93 0 0 0-8.52 15.04L2 22l5.1-1.48A10 10 0 1 0 12.04 2Zm0 18.18a8.15 8.15 0 0 1-4.15-1.13l-.3-.18-3.02.88.9-2.94-.2-.3a8.18 8.18 0 1 1 6.77 3.67Zm4.49-6.13c-.25-.13-1.49-.74-1.72-.82-.23-.08-.4-.12-.56.13-.17.25-.65.82-.8.98-.15.17-.3.19-.55.06-.25-.13-1.05-.39-2-.1-.74-.64-1.24-1.43-1.39-1.68-.14-.25-.01-.38.11-.5.12-.11.25-.3.38-.44.13-.15.17-.25.25-.42.08-.17.04-.32-.02-.45-.07-.12-.56-1.36-.77-1.86-.2-.49-.4-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.23.9 2.42 1.02 2.59.13.17 1.77 2.7 4.28 3.78.6.26 1.06.41 1.42.52.6.19 1.15.16 1.58.1.48-.08 1.49-.61 1.7-1.2.21-.59.21-1.1.15-1.2-.06-.1-.23-.16-.48-.29Z" />
                                </svg>
                                Pesan via WhatsApp
                            </a>
                            <a href="#menu" class="inline-flex min-h-12 items-center justify-center rounded-lg border border-white/40 px-5 font-semibold text-white transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white">
                                Jelajahi Menu
                            </a>
                        </div>
                        <p class="mt-3 text-sm text-red-100">WA Delivery: <a href="https://wa.me/6282110009878" target="_blank" rel="noopener noreferrer" class="font-bold text-white underline decoration-amber-300 underline-offset-4">0821-1000-9878</a></p>
                    </div>

                    <div class="rounded-2xl border border-white/20 bg-white/10 p-5 shadow-2xl backdrop-blur-sm sm:p-7">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-200">Spesial untuk kamu</p>
                        <p class="mt-3 text-2xl font-extrabold leading-snug sm:text-3xl">Makan enak, makin puas.</p>
                        <div class="mt-5 rounded-xl bg-amber-400 p-4 text-red-950 sm:p-5">
                            <p class="text-xs font-extrabold uppercase tracking-wider">Promo</p>
                            <p class="mt-1 text-xl font-extrabold sm:text-2xl">FREE Upsize Nasi</p>
                            <p class="mt-1 text-sm font-semibold">Deliv Area PBB</p>
                        </div>
                        <div class="mt-5">
                            <p class="text-sm font-semibold text-red-50">Pesan juga di</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="rounded-full bg-white px-3 py-2 text-xs font-bold text-red-700 sm:text-sm">GoFood</span>
                                <span class="rounded-full bg-white px-3 py-2 text-xs font-bold text-red-700 sm:text-sm">GrabFood</span>
                                <span class="rounded-full bg-white px-3 py-2 text-xs font-bold text-red-700 sm:text-sm">ShopeeFood</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="menu" class="scroll-mt-24 py-10 sm:py-14">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-[0.14em] text-red-600">Dari dapur kami</p>
                            <h2 class="mt-1 text-3xl font-extrabold tracking-tight text-stone-900 sm:text-4xl">Menu Chicken William</h2>
                            <p class="mt-2 max-w-2xl text-sm leading-6 text-stone-600 sm:text-base">Temukan menu favoritmu. Ketersediaan menu diperbarui langsung oleh tim Chicken William.</p>
                        </div>
                        @auth
                            @if (in_array(auth()->user()->role, ['owner', 'admin_kasir'], true))
                                <a href="{{ route('menu.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-red-200 bg-white px-4 text-sm font-bold text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500">
                                    Kelola Ketersediaan Menu
                                </a>
                            @endif
                        @endauth
                    </div>

                    <div x-data="menuCatalog(@js($menus), @js($categories))" class="mt-6">
                        <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:p-5">
                            <label for="cari-menu" class="block text-sm font-semibold text-stone-700">Cari nama menu</label>
                            <div class="relative mt-2">
                                <svg aria-hidden="true" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m16 16 4 4"></path>
                                </svg>
                                <input id="cari-menu" type="search" x-model.trim="search" placeholder="Contoh: chicken katsu"
                                    class="min-h-12 w-full rounded-xl border-stone-300 pl-10 pr-4 shadow-sm placeholder:text-stone-400 focus:border-red-500 focus:ring-red-500">
                            </div>

                            <div class="mt-4 flex gap-2 overflow-x-auto pb-2" role="group" aria-label="Filter kategori menu">
                                <template x-for="category in categories" :key="category">
                                    <button type="button" @click="selectedCategory = category"
                                        :aria-pressed="selectedCategory === category"
                                        :class="selectedCategory === category ? 'border-red-600 bg-red-600 text-white' : 'border-stone-200 bg-white text-stone-700 hover:border-red-300 hover:text-red-700'"
                                        class="min-h-10 shrink-0 rounded-full border px-4 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                                        x-text="category">
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                            <template x-for="menu in filteredMenus" :key="menu.id">
                                <article class="flex min-h-64 flex-col rounded-2xl border border-stone-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-red-200 hover:shadow-md">
                                    <div class="flex items-start justify-between gap-3">
                                        <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700" x-text="menu.kategori"></span>
                                        <span class="flex flex-wrap justify-end gap-1.5">
                                            <template x-if="menu.is_favorit">
                                                <span class="rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-bold text-amber-900">★ Favorit</span>
                                            </template>
                                            <template x-if="menu.is_baru">
                                                <span class="rounded-full bg-red-600 px-2.5 py-1 text-[11px] font-extrabold text-white">NEW</span>
                                            </template>
                                        </span>
                                    </div>

                                    <div class="mt-5 flex flex-1 flex-col">
                                        <h3 class="text-lg font-bold leading-snug text-stone-900" x-text="menu.nama_menu"></h3>
                                        <div class="mt-auto flex items-end justify-between gap-3 pt-5">
                                            <div>
                                                <template x-if="menu.harga_varian">
                                                    <div>
                                                        <p class="text-sm font-extrabold leading-6 text-red-700">
                                                            <span x-text="formatRupiah(menu.harga)"></span>
                                                            <span class="px-1 text-stone-400">/</span>
                                                            <span x-text="formatRupiah(menu.harga_varian)"></span>
                                                        </p>
                                                        <p class="mt-0.5 text-xs text-stone-500" x-text="menu.keterangan_varian"></p>
                                                    </div>
                                                </template>
                                                <template x-if="!menu.harga_varian">
                                                    <p class="text-lg font-extrabold text-red-700" x-text="formatRupiah(menu.harga)"></p>
                                                </template>
                                            </div>
                                            <span :class="menu.is_tersedia ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                                class="inline-flex min-h-8 shrink-0 items-center rounded-full px-3 text-xs font-bold"
                                                x-text="menu.is_tersedia ? 'Tersedia' : 'Habis'">
                                            </span>
                                        </div>
                                    </div>
                                </article>
                            </template>

                            <template x-if="filteredMenus.length === 0">
                                <div class="col-span-full rounded-2xl border border-dashed border-stone-300 bg-white px-5 py-12 text-center">
                                    <p class="text-lg font-bold text-stone-800">Menu tidak ditemukan</p>
                                    <p class="mt-1 text-sm text-stone-500">Coba kata kunci atau kategori yang berbeda.</p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-stone-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-6 text-sm text-stone-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <p class="font-bold tracking-wide text-stone-800">CHICKEN WILLIAM</p>
                <p>The Best Boneless Chicken In Town</p>
            </div>
        </footer>
    </body>
</html>
