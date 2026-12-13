<x-layout title="My Dashboard">
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-gradient-to-r from-brand-800 to-brand-950 px-6 py-8 text-white shadow-sm sm:px-10">
            <p class="section-eyebrow !text-gold-300">My account</p>
            <h1 class="mt-2 font-display text-3xl font-bold sm:text-4xl">Welcome, {{ auth()->user()->name }}</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-brand-50/90">Aap apne account mein sign in hain. Neeche se categories browse karen, pasandeeda design chunen aur WhatsApp par order karen.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('clothes.index') }}" class="btn-primary !bg-white !text-brand-800 hover:!bg-brand-50">Browse Clothes</a>
                <a href="{{ config('shop.whatsapp_link') }}" target="_blank" rel="noopener" class="btn-whatsapp">Order on WhatsApp</a>
            </div>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <a href="{{ route('clothes.index') }}#women" class="stat-card transition hover:border-brand-300 hover:shadow-md">
                <p class="font-display text-lg font-bold text-stone-900">Women's Wear</p>
                <p class="mt-1 text-sm text-stone-500">Embroidered suits aur outfits</p>
                <span class="mt-3 inline-block text-sm font-semibold text-brand-700">Shop now →</span>
            </a>
            <a href="{{ route('clothes.index') }}#girls" class="stat-card transition hover:border-brand-300 hover:shadow-md">
                <p class="font-display text-lg font-bold text-stone-900">Girls Dresses</p>
                <p class="mt-1 text-sm text-stone-500">Party aur daily wear dresses</p>
                <span class="mt-3 inline-block text-sm font-semibold text-brand-700">Shop now →</span>
            </a>
            <a href="{{ route('purses.index') }}" class="stat-card transition hover:border-brand-300 hover:shadow-md">
                <p class="font-display text-lg font-bold text-stone-900">Purses &amp; Bags</p>
                <p class="mt-1 text-sm text-stone-500">Trendy crossbody aur handbags</p>
                <span class="mt-3 inline-block text-sm font-semibold text-brand-700">Shop now →</span>
            </a>
            <a href="{{ route('bedsets.index') }}" class="stat-card transition hover:border-brand-300 hover:shadow-md">
                <p class="font-display text-lg font-bold text-stone-900">Bed Sets</p>
                <p class="mt-1 text-sm text-stone-500">Soft aur colourful razayi sets</p>
                <span class="mt-3 inline-block text-sm font-semibold text-brand-700">Shop now →</span>
            </a>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-3">
            <div class="rounded-2xl border border-brand-100 bg-white p-6 shadow-sm lg:col-span-2">
                <h2 class="font-display text-xl font-bold text-stone-900">How ordering works</h2>
                <ol class="mt-4 space-y-3 text-sm text-stone-600">
                    <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">1</span> Category page par apna pasandeeda design chunen.</li>
                    <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">2</span> "Order on WhatsApp" button dabayen aur design ki tasveer bhejen.</li>
                    <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">3</span> Price aur availability confirm karke order mukammal karen.</li>
                </ol>
            </div>

            <div class="rounded-2xl border border-brand-100 bg-white p-6 shadow-sm">
                <h2 class="font-display text-xl font-bold text-stone-900">Account</h2>
                <p class="mt-3 text-sm font-semibold text-stone-800">{{ auth()->user()->name }}</p>
                <p class="text-sm text-stone-500">{{ auth()->user()->email }}</p>
                <div class="mt-5 space-y-2">
                    <a href="{{ route('profile.edit') }}" class="btn-outline w-full !py-2.5">Profile settings</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-primary w-full !py-2.5">Log out</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layout>
