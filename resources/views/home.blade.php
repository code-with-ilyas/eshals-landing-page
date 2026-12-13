<x-layout title="Home" description="Eshal's Collection — beautiful dresses for little girls, women and gents, plus purses and bed sets. Browse the collection and order easily on WhatsApp.">

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-brand-950">
        <div class="absolute inset-0">
            <video class="h-full w-full object-cover opacity-50" autoplay muted loop playsinline poster="{{ asset('assets/images/23.jpg') }}">
                <source src="{{ asset('assets/images/50.mp4') }}" type="video/mp4">
            </video>
            <div class="absolute inset-0 bg-gradient-to-r from-brand-950/90 via-brand-950/60 to-brand-950/20"></div>
        </div>

        <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-20 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8 lg:py-28">
            <div class="reveal">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-gold-300">New Collection Available</p>
                <h1 class="mt-4 font-display text-4xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl">
                    Dress Beautiful,<br>Feel Confident
                </h1>
                <p class="mt-5 max-w-xl text-base leading-relaxed text-brand-100 sm:text-lg">
                    Beautiful and high-quality dresses for little girls, women and gents — plus trendy purses and cosy bed sets. Style, comfort and unique designs for every occasion.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#categories" class="btn-primary">Shop Categories</a>
                    <a href="{{ config('shop.whatsapp_link') }}" target="_blank" rel="noopener" class="btn-whatsapp">Order on WhatsApp</a>
                </div>
                <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm text-brand-100">
                    <li class="flex items-center gap-2"><span class="text-gold-300">✓</span> Quality fabric</li>
                    <li class="flex items-center gap-2"><span class="text-gold-300">✓</span> Neat stitching</li>
                    <li class="flex items-center gap-2"><span class="text-gold-300">✓</span> Home delivery</li>
                    <li class="flex items-center gap-2"><span class="text-gold-300">✓</span> Easy exchange</li>
                </ul>
            </div>

            <div class="reveal hidden lg:block">
                <div class="grid grid-cols-2 gap-4">
                    <img src="{{ asset('assets/images/24.jpg') }}" alt="Women's fancy embroidered suit" class="aspect-[3/4] w-full rounded-2xl object-cover shadow-2xl">
                    <img src="{{ asset('assets/images/21.jpg') }}" alt="Girls party dress" class="mt-10 aspect-[3/4] w-full rounded-2xl object-cover shadow-2xl">
                </div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section id="categories" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="reveal mx-auto max-w-2xl text-center">
            <p class="section-eyebrow">Shop by Category</p>
            <h2 class="section-title">Our Categories</h2>
            <p class="mt-3 text-stone-600">Stay updated with the latest collections and offers from Eshal's Collection.</p>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($categories as $category)
                <div class="reveal {{ $loop->last ? 'sm:col-span-2 lg:col-span-1' : '' }}">
                    <x-category-card :category="$category" />
                </div>
            @endforeach

            <div class="reveal flex flex-col items-start justify-center rounded-2xl bg-brand-700 p-8 text-white">
                <h3 class="font-display text-2xl font-bold">Looking for something specific?</h3>
                <p class="mt-2 text-sm leading-relaxed text-brand-100">Send us a photo or describe the design on WhatsApp — we will help you find the perfect outfit.</p>
                <a href="{{ config('shop.whatsapp_link') }}" target="_blank" rel="noopener" class="btn-whatsapp mt-5">Chat on WhatsApp</a>
            </div>
        </div>
    </section>

    {{-- Featured products --}}
    <section id="featured" class="scroll-mt-24 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="reveal flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="section-eyebrow">Handpicked for You</p>
                    <h2 class="section-title">Featured Products</h2>
                    <p class="mt-3 max-w-xl text-stone-600">Prices and availability are confirmed on WhatsApp — tap any product to order.</p>
                </div>
                <a href="{{ route('clothes.index') }}" class="btn-outline">View All Clothes</a>
            </div>

            <div class="mt-10 grid grid-cols-2 gap-5 lg:grid-cols-4">
                @foreach ($featured as $product)
                    <div class="reveal">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- About --}}
    <section id="about" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <div class="reveal relative">
                <img src="{{ asset('assets/images/29.jpg') }}" alt="About Eshal's Collection" class="aspect-[4/3] w-full rounded-3xl object-cover shadow-lg">
                <div class="absolute -bottom-5 -right-2 rounded-2xl bg-brand-700 px-5 py-4 text-white shadow-lg sm:right-6">
                    <p class="font-display text-lg font-bold">Trusted Quality</p>
                    <p class="text-xs text-brand-100">Made with love &amp; care</p>
                </div>
            </div>

            <div class="reveal">
                <p class="section-eyebrow">About Us</p>
                <h2 class="section-title">About Eshal's Collection</h2>
                <p class="mt-4 leading-relaxed text-stone-600">
                    Eshal's Collection is a trusted brand offering beautiful and high-quality dresses for little girls, women and gents. We focus on style, comfort and unique designs that make every outfit memorable.
                </p>
                <blockquote class="mt-5 border-l-4 border-gold-400 bg-white px-5 py-4 text-stone-700 shadow-sm">
                    Our goal is to ensure every girl and woman can enjoy fashionable, comfortable and premium-quality clothing that suits her personality.
                </blockquote>
                <p class="mt-5 leading-relaxed text-stone-600">
                    Each dress at Eshal's Collection is made with love, care and attention to detail. We use fine materials and creative designs to provide outfits that are stylish, comfortable and perfect for every occasion. Your satisfaction is our priority.
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="#categories" class="btn-primary">Explore Collection</a>
                    <a href="{{ config('shop.whatsapp_link') }}" target="_blank" rel="noopener" class="btn-outline">Ask on WhatsApp</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Services / Why choose us --}}
    <section id="services" class="scroll-mt-24 bg-brand-50">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="reveal mx-auto max-w-2xl text-center">
                <p class="section-eyebrow">Why Choose Us</p>
                <h2 class="section-title">Our Services</h2>
                <p class="mt-3 text-stone-600">Providing quality and stylish clothing for every occasion.</p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="reveal rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-100">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-100 text-brand-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <h3 class="mt-4 font-semibold text-stone-900">Quality Fabric</h3>
                    <p class="mt-2 text-sm leading-relaxed text-stone-600">Premium quality fabrics chosen for comfort, colour and long-lasting wear.</p>
                </div>

                <div class="reveal rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-100">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-100 text-brand-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243zM21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <h3 class="mt-4 font-semibold text-stone-900">Neat Stitching</h3>
                    <p class="mt-2 text-sm leading-relaxed text-stone-600">Careful cutting and clean finishing so every outfit looks perfect from every angle.</p>
                </div>

                <div class="reveal rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-100">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-100 text-brand-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
                    </span>
                    <h3 class="mt-4 font-semibold text-stone-900">Home Delivery</h3>
                    <p class="mt-2 text-sm leading-relaxed text-stone-600">Order from home on WhatsApp and get your parcel delivered to your doorstep.</p>
                </div>

                <div class="reveal rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-100">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-100 text-brand-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                    </span>
                    <h3 class="mt-4 font-semibold text-stone-900">Easy Exchange</h3>
                    <p class="mt-2 text-sm leading-relaxed text-stone-600">Size or colour issue? Message us on WhatsApp and we will help you exchange it.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- How to order --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="reveal mx-auto max-w-2xl text-center">
            <p class="section-eyebrow">Simple &amp; Easy</p>
            <h2 class="section-title">How to Order</h2>
        </div>
        <div class="mt-10 grid gap-5 md:grid-cols-3">
            <div class="reveal rounded-2xl bg-white p-6 text-center shadow-sm ring-1 ring-stone-100">
                <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-brand-700 font-display text-lg font-bold text-white">1</span>
                <h3 class="mt-4 font-semibold text-stone-900">Choose Your Design</h3>
                <p class="mt-2 text-sm text-stone-600">Browse categories and pick the outfit, purse or bed set you love.</p>
            </div>
            <div class="reveal rounded-2xl bg-white p-6 text-center shadow-sm ring-1 ring-stone-100">
                <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-brand-700 font-display text-lg font-bold text-white">2</span>
                <h3 class="mt-4 font-semibold text-stone-900">Order on WhatsApp</h3>
                <p class="mt-2 text-sm text-stone-600">Tap the WhatsApp button and confirm price, size and colour with us.</p>
            </div>
            <div class="reveal rounded-2xl bg-white p-6 text-center shadow-sm ring-1 ring-stone-100">
                <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-brand-700 font-display text-lg font-bold text-white">3</span>
                <h3 class="mt-4 font-semibold text-stone-900">Delivered to You</h3>
                <p class="mt-2 text-sm text-stone-600">Your order is packed with care and delivered to your home.</p>
            </div>
        </div>
    </section>

    {{-- Contact CTA --}}
    <section id="contact" class="scroll-mt-24 bg-brand-900">
        <div class="mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8">
            <div class="reveal mx-auto max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-gold-300">Get in Touch</p>
                <h2 class="mt-3 font-display text-3xl font-bold text-white sm:text-4xl">Have a Question or Want to Order?</h2>
                <p class="mt-4 text-brand-100">Join our WhatsApp group for the latest designs, prices and offers — or message us any time about sizes, colours and delivery.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ config('shop.whatsapp_link') }}" target="_blank" rel="noopener" class="btn-whatsapp">Join WhatsApp Group</a>
                    <a href="#categories" class="inline-flex items-center justify-center rounded-full border border-white/40 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white hover:text-brand-900">Browse Categories</a>
                </div>
            </div>
        </div>
    </section>
</x-layout>
