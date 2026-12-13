<x-guest-layout>
    <div class="text-center">
        <p class="section-eyebrow">Password help</p>
        <h2 class="mt-2 font-display text-3xl font-bold text-stone-900">Set a new password</h2>
        <p class="mt-2 text-sm text-stone-500">Choose a strong password you have not used before.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="form-label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                   placeholder="you@example.com" class="form-input">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="form-label">New password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   placeholder="At least 8 characters" class="form-input">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Confirm new password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   placeholder="Repeat your new password" class="form-input">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full !rounded-xl !py-3">
            Reset password
        </button>
    </form>
</x-guest-layout>
