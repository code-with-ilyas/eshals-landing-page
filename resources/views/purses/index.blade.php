<x-layout title="Purses & Bags" description="Trendy, high-quality purses and crossbody bags at Eshal's Collection. Order easily on WhatsApp.">

    <section class="bg-brand-900">
        <div class="mx-auto max-w-7xl px-4 py-14 text-center sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-gold-300">Eshal's Collection</p>
            <h1 class="mt-3 font-display text-4xl font-bold text-white sm:text-5xl">Purses &amp; Bags</h1>
            <p class="mx-auto mt-4 max-w-2xl text-brand-100">Trendy, high-quality purses and bags to complement any outfit — for daily use and special occasions alike.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="reveal">
            <p class="section-eyebrow">Complete Your Look</p>
            <h2 class="section-title">Our Purse Collection</h2>
            <p class="mt-3 max-w-2xl text-stone-600">Prices and colour availability are confirmed on WhatsApp — tap any bag to order.</p>
        </div>
        <div class="mt-8 grid grid-cols-2 gap-5 lg:grid-cols-4">
            @foreach ($products as $product)
                <div class="reveal"><x-product-card :product="$product" /></div>
            @endforeach
        </div>
    </section>

    <section class="bg-brand-50">
        <div class="mx-auto max-w-7xl px-4 py-12 text-center sm:px-6 lg:px-8">
            <div class="reveal mx-auto max-w-2xl">
                <h2 class="font-display text-2xl font-bold text-stone-900">Looking for a different colour?</h2>
                <p class="mt-2 text-stone-600">Ask us on WhatsApp — we will share the colours currently available.</p>
                <a href="{{ config('shop.whatsapp_link') }}" target="_blank" rel="noopener" class="btn-whatsapp mt-5">Ask on WhatsApp</a>
            </div>
        </div>
    </section>
</x-layout>
