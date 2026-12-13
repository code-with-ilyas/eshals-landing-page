<x-layout title="Clothes" description="Shop women's embroidered suits, men's wear and girls dresses at Eshal's Collection. Order easily on WhatsApp.">

    <section class="bg-brand-900">
        <div class="mx-auto max-w-7xl px-4 py-14 text-center sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-gold-300">Eshal's Collection</p>
            <h1 class="mt-3 font-display text-4xl font-bold text-white sm:text-5xl">Clothes Collection</h1>
            <p class="mx-auto mt-4 max-w-2xl text-brand-100">Beautiful outfits for women, men and little girls — quality fabric, neat stitching and designs for every occasion.</p>
            <nav class="mt-7 flex flex-wrap justify-center gap-2" aria-label="Clothes sections">
                <a href="#women" class="rounded-full bg-white/10 px-5 py-2 text-sm font-medium text-white transition hover:bg-white hover:text-brand-900">Women's Wear</a>
                <a href="#men" class="rounded-full bg-white/10 px-5 py-2 text-sm font-medium text-white transition hover:bg-white hover:text-brand-900">Men's Wear</a>
                <a href="#girls" class="rounded-full bg-white/10 px-5 py-2 text-sm font-medium text-white transition hover:bg-white hover:text-brand-900">Girls Dresses</a>
            </nav>
        </div>
    </section>

    <section id="women" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-14 sm:px-6 lg:px-8">
        <div class="reveal">
            <p class="section-eyebrow">Elegant &amp; Stylish</p>
            <h2 class="section-title">Women's Wear</h2>
            <p class="mt-3 max-w-2xl text-stone-600">Embroidered unstitched suits and elegant outfits crafted with premium quality fabrics — perfect for daily wear, parties and festive occasions.</p>
        </div>
        <div class="mt-8 grid grid-cols-2 gap-5 lg:grid-cols-4">
            @foreach ($women as $product)
                <div class="reveal"><x-product-card :product="$product" /></div>
            @endforeach
        </div>
    </section>

    <section id="men" class="scroll-mt-24 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="reveal">
                <p class="section-eyebrow">Modern &amp; Classy</p>
                <h2 class="section-title">Men's Wear</h2>
                <p class="mt-3 max-w-2xl text-stone-600">Modern and classy menswear for casual and formal occasions. More designs are added regularly — ask on WhatsApp for the latest range.</p>
            </div>
            <div class="mt-8 grid grid-cols-2 gap-5 lg:grid-cols-4">
                @foreach ($men as $product)
                    <div class="reveal"><x-product-card :product="$product" /></div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="girls" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-14 sm:px-6 lg:px-8">
        <div class="reveal">
            <p class="section-eyebrow">Cute &amp; Comfortable</p>
            <h2 class="section-title">Girls Dresses</h2>
            <p class="mt-3 max-w-2xl text-stone-600">Beautiful and stylish dresses for little girls — perfect for parties, festive days and daily wear.</p>
        </div>
        <div class="mt-8 grid grid-cols-2 gap-5 lg:grid-cols-4">
            @foreach ($girls as $product)
                <div class="reveal"><x-product-card :product="$product" /></div>
            @endforeach
        </div>
    </section>

    <section class="bg-brand-50">
        <div class="mx-auto max-w-7xl px-4 py-12 text-center sm:px-6 lg:px-8">
            <div class="reveal mx-auto max-w-2xl">
                <h2 class="font-display text-2xl font-bold text-stone-900">Didn't find your size or colour?</h2>
                <p class="mt-2 text-stone-600">Message us on WhatsApp — new designs arrive regularly and we will help you choose.</p>
                <a href="{{ config('shop.whatsapp_link') }}" target="_blank" rel="noopener" class="btn-whatsapp mt-5">Ask on WhatsApp</a>
            </div>
        </div>
    </section>
</x-layout>
