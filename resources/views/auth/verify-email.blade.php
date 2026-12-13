<x-guest-layout>
    <div class="text-center">
        <p class="section-eyebrow">Almost there</p>
        <h2 class="mt-2 font-display text-3xl font-bold text-stone-900">Verify your email</h2>
        <p class="mt-2 text-sm text-stone-500">Thanks for signing up! Please click the verification link we emailed you. If you did not receive it, we will gladly send another.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            A new verification link has been sent to your email address.
        </div>
    @endif

    <div class="mt-6 space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary w-full !rounded-xl !py-3">
                Resend verification email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-outline w-full !rounded-xl !py-3">
                Log out
            </button>
        </form>
    </div>
</x-guest-layout>
