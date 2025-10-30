<x-guest-layout>
    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-blue-900">Masuk ke SIM-RS</h2>
        <p class="mt-1 text-sm text-blue-800">Gunakan email dan kata sandi akun Anda.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Username -->
        <div>
            <x-input-label for="username" :value="__('Username')" class="text-blue-900 font-semibold" />
            <x-text-input id="username" class="block mt-1 w-full bg-blue-50 text-blue-900 font-semibold border-blue-200 shadow-sm placeholder-blue-600 focus:ring-2 focus:ring-blue-400" type="text" name="username" :value="old('username')" required autofocus autocomplete="username" placeholder="Username" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-blue-900 font-semibold" />

            <x-text-input id="password" class="block mt-1 w-full bg-blue-50 text-blue-900 font-semibold border-blue-200 shadow-sm placeholder-blue-600 focus:ring-2 focus:ring-blue-400"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-blue-200 bg-white/10 text-blue-700 shadow-sm focus:ring-blue-400" name="remember">
                <span class="ms-2 text-sm text-blue-900">Ingat saya</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-blue-700 hover:text-blue-900 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-300" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif

            <x-primary-button class="ms-3 bg-blue-700 hover:bg-blue-800 text-white focus:ring-blue-300">
                Masuk
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
