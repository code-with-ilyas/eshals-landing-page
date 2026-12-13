<footer class="bg-brand-950 text-brand-100">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div>
            <p class="font-display text-2xl font-bold tracking-wide text-white">ESHAL'S COLLECTION</p>
            <p class="mt-3 text-sm leading-relaxed text-brand-200">
                A trusted brand offering beautiful, high-quality dresses for little girls, women and gents — made with love, care and attention to detail.
            </p>
            <a href="{{ config('shop.whatsapp_link') }}" target="_blank" rel="noopener" class="btn-whatsapp mt-5">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.5 14.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.48-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.9 1.22 3.1.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.89.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35zM12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 1 1 8.38 4.63zm0-21.79C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.9 11.9 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9C23.94 5.34 18.6 0 12.05 0z"/></svg>
                Order on WhatsApp
            </a>
        </div>

        <div>
            <h3 class="text-sm font-semibold uppercase tracking-widest text-gold-300">Categories</h3>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a href="{{ route('clothes.index') }}#women" class="text-brand-200 transition hover:text-white">Women's Wear</a></li>
                <li><a href="{{ route('clothes.index') }}#men" class="text-brand-200 transition hover:text-white">Men's Wear</a></li>
                <li><a href="{{ route('clothes.index') }}#girls" class="text-brand-200 transition hover:text-white">Girls Dresses</a></li>
                <li><a href="{{ route('purses.index') }}" class="text-brand-200 transition hover:text-white">Purses &amp; Bags</a></li>
                <li><a href="{{ route('bedsets.index') }}" class="text-brand-200 transition hover:text-white">Bed Sets</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-semibold uppercase tracking-widest text-gold-300">Quick Links</h3>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a href="{{ route('home') }}" class="text-brand-200 transition hover:text-white">Home</a></li>
                <li><a href="{{ route('home') }}#featured" class="text-brand-200 transition hover:text-white">Featured Products</a></li>
                <li><a href="{{ route('home') }}#about" class="text-brand-200 transition hover:text-white">About Us</a></li>
                <li><a href="{{ route('home') }}#services" class="text-brand-200 transition hover:text-white">Our Services</a></li>
                <li><a href="{{ route('home') }}#contact" class="text-brand-200 transition hover:text-white">Contact</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-semibold uppercase tracking-widest text-gold-300">How to Order</h3>
            <ol class="mt-4 list-decimal space-y-2 pl-5 text-sm text-brand-200">
                <li>Choose a design you like.</li>
                <li>Tap “Order on WhatsApp”.</li>
                <li>Confirm size, colour and delivery details.</li>
                <li>Your order is delivered to your home.</li>
            </ol>
            <p class="mt-4 text-sm text-brand-200">Prices and availability are confirmed on WhatsApp.</p>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-5 text-xs text-brand-300 sm:px-6 lg:px-8">
            <p>Copyright © {{ config('shop.copyright_year') }} {{ config('shop.brand') }}. All Rights Reserved.</p>
            <p>Made with care for girls, women and gents.</p>
        </div>
    </div>
</footer>
