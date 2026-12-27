<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h1 class="text-center text-xl font-semibold">Welcome back</h1>
    <p class="mb-5 mt-1 text-center text-xs text-neutral-500">Log in to your account.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email address')" />
            <x-text-input id="email" class="mt-1 block w-full rounded-md border-neutral-300 focus:border-black focus:ring-black" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" />
                @if (Route::has('password.request'))
                    <a class="text-xs text-neutral-700 underline" href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
                @endif
            </div>

            <x-text-input id="password" class="mt-1 block w-full rounded-md border-neutral-300 focus:border-black focus:ring-black"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-neutral-400 text-black shadow-sm focus:ring-black" name="remember">
                <span class="ms-2 text-xs text-neutral-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <button type="submit" class="mt-5 w-full rounded-md bg-black px-4 py-2.5 text-xs font-medium text-white hover:bg-neutral-800">
            {{ __('Log in') }}
        </button>
    </form>
</x-guest-layout>
