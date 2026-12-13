<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('shop.brand') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-stone-800 antialiased">
        <div class="flex min-h-screen">
            {{-- Brand panel --}}
            <div class="relative hidden w-1/2 overflow-hidden lg:block">
                <img src="{{ asset('assets/images/24.jpg') }}" alt="Eshal's Collection outfit" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-brand-950/95 via-brand-900/70 to-brand-900/30"></div>
                <div class="relative flex h-full flex-col justify-between p-12 text-white">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white/15 font-display text-xl font-bold ring-1 ring-white/40">E</span>
                        <span class="leading-tight">
                            <span class="block font-display text-2xl font-bold tracking-wide">ESHAL'S COLLECTION</span>
                            <span class="block text-[11px] uppercase tracking-[0.2em] text-brand-100">Girls · Women · Gents</span>
                        </span>
                    </a>

                    <div>
                        <p class="section-eyebrow !text-gold-300">Welcome to the boutique</p>
                        <h1 class="mt-3 font-display text-4xl font-bold leading-tight">Beautiful dresses for every occasion.</h1>
                        <p class="mt-4 max-w-md text-sm leading-relaxed text-brand-50/90">Sign in to manage your account, or create one in a minute. Browse girls, women and gents collections, purses and bed sets — and order easily on WhatsApp.</p>
                        <ul class="mt-6 space-y-2 text-sm text-brand-50/90">
                            <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-gold-400"></span> New designs added regularly</li>
                            <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-gold-400"></span> Easy WhatsApp ordering</li>
                            <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-gold-400"></span> Premium quality fabrics</li>
                        </ul>
                    </div>

                    <p class="text-xs text-brand-100/70">© {{ config('shop.copyright_year') }} {{ config('shop.brand') }}</p>
                </div>
            </div>

            {{-- Form panel --}}
            <div class="flex w-full flex-col items-center justify-center bg-cream px-4 py-10 sm:px-8 lg:w-1/2">
                <a href="{{ route('home') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-700 font-display text-xl font-bold text-white">E</span>
                    <span class="leading-tight">
                        <span class="block font-display text-xl font-bold tracking-wide text-brand-800">ESHAL'S COLLECTION</span>
                        <span class="block text-[11px] uppercase tracking-[0.2em] text-stone-500">Girls · Women · Gents</span>
                    </span>
                </a>

                <div class="w-full max-w-md rounded-3xl border border-brand-100 bg-white p-8 shadow-xl shadow-brand-900/5">
                    {{ $slot }}
                </div>

                <a href="{{ route('home') }}" class="mt-6 text-sm font-medium text-stone-500 transition hover:text-brand-700">← Back to home</a>
            </div>
        </div>
    </body>
</html>
