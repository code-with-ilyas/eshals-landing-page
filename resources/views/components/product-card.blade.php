@props(['product'])

<article class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-100 transition hover:shadow-lg">
    <div class="relative aspect-[4/5] overflow-hidden bg-stone-100">
        <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" loading="lazy"
             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @if (!empty($product['tag']))
            <span class="absolute left-3 top-3 rounded-full bg-brand-700/90 px-3 py-1 text-[11px] font-semibold uppercase tracking-wide text-white">{{ $product['tag'] }}</span>
        @endif
    </div>
    <div class="p-4">
        <h3 class="line-clamp-2 min-h-[2.5rem] text-sm font-semibold text-stone-900">{{ $product['name'] }}</h3>
        @if (!empty($product['category']))
            <p class="mt-1 text-xs uppercase tracking-wide text-stone-500">{{ $product['category'] }}</p>
        @endif
        <a href="{{ config('shop.whatsapp_link') }}" target="_blank" rel="noopener" class="btn-whatsapp mt-3 w-full !px-4 !py-2 text-xs">
            Order on WhatsApp
        </a>
    </div>
</article>
