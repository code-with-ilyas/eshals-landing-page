@props([
    'title' => null,
    'description' => 'Eshal\'s Collection — beautiful dresses for little girls, women and gents, plus purses and bed sets. Order easily on WhatsApp.',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title.' — ' : '' }}{{ config('shop.brand') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
    {{-- Announcement bar --}}
    <div class="bg-brand-900 text-brand-50">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-4 gap-y-1 px-4 py-2 text-center text-xs sm:text-sm">
            <span>New designs added regularly — order your favourite outfit on WhatsApp.</span>
            <a href="{{ config('shop.whatsapp_link') }}" target="_blank" rel="noopener" class="font-semibold text-gold-300 underline-offset-2 hover:underline">Join WhatsApp</a>
        </div>
    </div>

    {{-- Header --}}
    <header class="sticky top-0 z-50 border-b border-brand-100 bg-white/95 shadow-sm backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8" x-data="{ mobileOpen: false, categoriesOpen: false }">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-700 font-display text-xl font-bold text-white">E</span>
                <span class="leading-tight">
                    <span class="block font-display text-xl font-bold tracking-wide text-brand-800 sm:text-2xl">ESHAL'S COLLECTION</span>
                    <span class="block text-[11px] uppercase tracking-[0.2em] text-stone-500">Girls · Women · Gents</span>
                </span>
            </a>

            <nav class="hidden items-center gap-7 lg:flex" aria-label="Main">
                <a href="{{ route('home') }}" class="nav-link">Home</a>

                <div class="relative">
                    <button type="button" @click="categoriesOpen = !categoriesOpen" @click.outside="categoriesOpen = false" class="nav-link inline-flex items-center gap-1">
                        Categories
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="categoriesOpen" x-cloak class="absolute left-0 top-full mt-3 w-56 rounded-xl border border-stone-100 bg-white p-2 shadow-lg">
                        <a href="{{ route('clothes.index') }}#women" class="block rounded-lg px-3 py-2 text-sm text-stone-700 hover:bg-brand-50 hover:text-brand-700">Women's Wear</a>
                        <a href="{{ route('clothes.index') }}#men" class="block rounded-lg px-3 py-2 text-sm text-stone-700 hover:bg-brand-50 hover:text-brand-700">Men's Wear</a>
                        <a href="{{ route('clothes.index') }}#girls" class="block rounded-lg px-3 py-2 text-sm text-stone-700 hover:bg-brand-50 hover:text-brand-700">Girls Dresses</a>
                        <a href="{{ route('purses.index') }}" class="block rounded-lg px-3 py-2 text-sm text-stone-700 hover:bg-brand-50 hover:text-brand-700">Purses &amp; Bags</a>
                        <a href="{{ route('bedsets.index') }}" class="block rounded-lg px-3 py-2 text-sm text-stone-700 hover:bg-brand-50 hover:text-brand-700">Bed Sets</a>
                    </div>
                </div>

                <a href="{{ route('home') }}#featured" class="nav-link">Featured</a>
                <a href="{{ route('home') }}#about" class="nav-link">About</a>
                <a href="{{ route('home') }}#services" class="nav-link">Services</a>
                <a href="{{ route('home') }}#contact" class="nav-link">Contact</a>
            </nav>

            <div class="hidden items-center gap-3 lg:flex">
                @guest
                    <a href="{{ route('login') }}" class="nav-link">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary !px-5 !py-2">Register</a>
                @endguest
                @auth
                    @if (auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">Admin Dashboard</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-outline !px-5 !py-2">Logout</button>
                    </form>
                @endauth
            </div>

            <button type="button" @click="mobileOpen = !mobileOpen" class="inline-flex items-center justify-center rounded-lg p-2 text-stone-700 hover:bg-brand-50 lg:hidden" aria-label="Toggle menu">
                <svg x-show="!mobileOpen" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="mobileOpen" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>

            {{-- Mobile menu --}}
            <div x-show="mobileOpen" x-cloak class="absolute inset-x-0 top-full border-b border-brand-100 bg-white shadow-lg lg:hidden">
                <nav class="space-y-1 px-4 py-4" aria-label="Mobile">
                    <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-stone-700 hover:bg-brand-50">Home</a>
                    <a href="{{ route('clothes.index') }}#women" class="block rounded-lg px-3 py-2 text-sm font-medium text-stone-700 hover:bg-brand-50">Women's Wear</a>
                    <a href="{{ route('clothes.index') }}#men" class="block rounded-lg px-3 py-2 text-sm font-medium text-stone-700 hover:bg-brand-50">Men's Wear</a>
                    <a href="{{ route('clothes.index') }}#girls" class="block rounded-lg px-3 py-2 text-sm font-medium text-stone-700 hover:bg-brand-50">Girls Dresses</a>
                    <a href="{{ route('purses.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-stone-700 hover:bg-brand-50">Purses &amp; Bags</a>
                    <a href="{{ route('bedsets.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-stone-700 hover:bg-brand-50">Bed Sets</a>
                    <a href="{{ route('home') }}#about" class="block rounded-lg px-3 py-2 text-sm font-medium text-stone-700 hover:bg-brand-50">About</a>
                    <a href="{{ route('home') }}#contact" class="block rounded-lg px-3 py-2 text-sm font-medium text-stone-700 hover:bg-brand-50">Contact</a>
                    <div class="flex gap-3 px-3 pt-3">
                        @guest
                            <a href="{{ route('login') }}" class="btn-outline flex-1 !py-2">Login</a>
                            <a href="{{ route('register') }}" class="btn-primary flex-1 !py-2">Register</a>
                        @endguest
                        @auth
                            @if (auth()->user()->isSuperAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="btn-outline flex-1 !py-2">Admin</a>
                            @else
                                <a href="{{ route('dashboard') }}" class="btn-outline flex-1 !py-2">Dashboard</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="flex-1">
                                @csrf
                                <button type="submit" class="btn-primary w-full !py-2">Logout</button>
                            </form>
                        @endauth
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />

    {{-- Floating WhatsApp button --}}
    <a href="{{ config('shop.whatsapp_link') }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"
       class="fixed bottom-5 right-5 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg transition hover:scale-105">
        <svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24"><path d="M17.5 14.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.48-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.9 1.22 3.1.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.89.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35zM12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 1 1 8.38 4.63zm0-21.79C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.9 11.9 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9C23.94 5.34 18.6 0 12.05 0z"/></svg>
    </a>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var items = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) {
                items.forEach(function (el) { el.classList.add('is-visible'); });
                return;
            }
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            items.forEach(function (el) { observer.observe(el); });
        });
    </script>
</body>
</html>
