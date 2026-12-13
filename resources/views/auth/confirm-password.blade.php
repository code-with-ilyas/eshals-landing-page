<x-guest-layout>
    <div class="text-center">
        <p class="section-eyebrow">Secure area</p>
        <h2 class="mt-2 font-display text-3xl font-bold text-stone-900">Confirm your password</h2>
        <p class="mt-2 text-sm text-stone-500">Please confirm your password before continuing.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="Your password" class="form-input">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button type="submit" class="btn-primary w-full !rounded-xl !py-3">
            Confirm
        </button>
    </form>
</x-guest-layout>
