@props(['category'])

<a href="{{ route($category['route']) }}{{ $category['anchor'] ? '#'.$category['anchor'] : '' }}"
   class="group relative block overflow-hidden rounded-2xl shadow-sm ring-1 ring-stone-100">
    <div class="aspect-[4/5] sm:aspect-[3/4]">
        <img src="{{ asset($category['image']) }}" alt="{{ $category['name'] }}" loading="lazy"
             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-brand-950/85 via-brand-950/25 to-transparent"></div>
    <div class="absolute inset-x-0 bottom-0 p-5">
        <h3 class="font-display text-xl font-bold text-white">{{ $category['name'] }}</h3>
        <p class="mt-1 line-clamp-2 text-sm text-brand-100">{{ $category['description'] }}</p>
        <span class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-gold-300">
            Shop now
            <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </span>
    </div>
</a>
