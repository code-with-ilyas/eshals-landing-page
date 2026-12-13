<x-guest-layout>
    <div class="text-center">
        <p class="section-eyebrow">Password help</p>
        <h2 class="mt-2 font-display text-3xl font-bold text-stone-900">Forgot your password?</h2>
        <p class="mt-2 text-sm text-stone-500">No problem. Enter your email and we will send you a link to choose a new password.</p>
    </div>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="email" class="form-label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="you@example.com" class="form-input">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full !rounded-xl !py-3">
            Email password reset link
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-stone-500">
        Remembered it?
        <a href="{{ route('login') }}" class="font-medium text-brand-700 transition hover:text-brand-800 hover:underline">Back to sign in</a>
    </p>
</x-guest-layout>
