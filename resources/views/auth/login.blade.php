<x-guest-layout>
    <div class="mb-8 text-center">
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-orange-700">Chicken William</p>
        <h1 class="mt-2 text-2xl font-bold text-stone-900">Masuk ke Inventaris</h1>
        <p class="mt-2 text-sm text-stone-600">Kelola persediaan bahan baku gerai.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="username" class="block text-sm font-medium text-stone-700">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus autocomplete="username"
                class="mt-2 block min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-stone-700">Kata sandi</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                class="mt-2 block min-h-11 w-full rounded-lg border-stone-300 shadow-sm focus:border-orange-600 focus:ring-orange-600">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button type="submit" class="min-h-11 w-full rounded-lg bg-orange-700 px-4 py-2 font-semibold text-white transition hover:bg-orange-800 focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2">
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-xs text-stone-500">Gunakan akun yang diberikan oleh pemilik usaha.</p>
</x-guest-layout>
