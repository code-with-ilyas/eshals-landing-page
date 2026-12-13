<x-guest-layout>
    <div class="text-center">
        <p class="section-eyebrow">Welcome back</p>
        <h2 class="mt-2 font-display text-3xl font-bold text-stone-900">Sign in to your account</h2>
        <p class="mt-2 text-sm text-stone-500">Enter your email and password to continue.</p>
    </div>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="email" class="form-label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="you@example.com" class="form-input">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="form-label">Password</label>
            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                       placeholder="Your password" class="form-input pr-12">
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center px-3.5 text-stone-400 transition hover:text-brand-700" aria-label="Show or hide password">
                    <svg x-show="!show" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg x-show="show" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex cursor-pointer items-center">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-stone-300 text-brand-600 shadow-sm focus:ring-brand-500">
                <span class="ms-2 text-sm text-stone-600">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm font-medium text-brand-700 transition hover:text-brand-800 hover:underline">
                    Forgot your password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn-primary w-full !rounded-xl !py-3">
            Sign in
        </button>
    </form>

    <div class="mt-6 flex items-center gap-3 text-xs uppercase tracking-wider text-stone-400">
        <span class="h-px flex-1 bg-stone-200"></span>
        New to Eshal's?
        <span class="h-px flex-1 bg-stone-200"></span>
    </div>

    <a href="{{ route('register') }}" class="btn-outline mt-5 w-full !rounded-xl !py-3">
        Create an account
    </a>
</x-guest-layout>
