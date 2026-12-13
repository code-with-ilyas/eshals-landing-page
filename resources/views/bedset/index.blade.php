<x-layout title="Bed Sets" description="Soft and colourful 6-piece Vicky razayi bed sets at Eshal's Collection. Order easily on WhatsApp.">

    <section class="bg-brand-900">
        <div class="mx-auto max-w-7xl px-4 py-14 text-center sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-gold-300">Eshal's Collection</p>
            <h1 class="mt-3 font-display text-4xl font-bold text-white sm:text-5xl">Bed Sets</h1>
            <p class="mx-auto mt-4 max-w-2xl text-brand-100">Soft, colourful 6-piece Vicky razayi sets that make every bedroom feel fresh, warm and new.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="reveal">
            <p class="section-eyebrow">Comfort for Every Season</p>
            <h2 class="section-title">6Pc Vicky Razayi Sets</h2>
            <p class="mt-3 max-w-2xl text-stone-600">Each set includes a razayi, bed sheet and pillow covers in matching designs. Prices and availability are confirmed on WhatsApp.</p>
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
                <h2 class="font-display text-2xl font-bold text-stone-900">Want to see more designs?</h2>
                <p class="mt-2 text-stone-600">Join our WhatsApp group to see the latest bed set designs and offers.</p>
                <a href="{{ config('shop.whatsapp_link') }}" target="_blank" rel="noopener" class="btn-whatsapp mt-5">Join WhatsApp Group</a>
            </div>
        </div>
    </section>
</x-layout>
