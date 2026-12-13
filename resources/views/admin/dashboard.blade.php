<x-admin-layout title="Dashboard">
    <div class="rounded-3xl bg-gradient-to-r from-brand-800 to-brand-950 px-6 py-7 text-white shadow-sm sm:px-8">
        <p class="section-eyebrow !text-gold-300">Super Admin</p>
        <h2 class="mt-2 font-display text-3xl font-bold">Welcome back, {{ auth()->user()->name }}</h2>
        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-brand-50/90">Ye aap ka admin dashboard hai. Products, orders aur reports ke modules jald yahan add honge — abhi sidebar ke links dummy hain taake aap design aur layout dekh saken.</p>
    </div>

    {{-- Stats --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <div class="stat-card">
                <div class="flex items-start justify-between">
                    <p class="text-sm font-medium text-stone-500">{{ $stat['label'] }}</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                    </span>
                </div>
                <p class="mt-3 font-display text-3xl font-bold text-stone-900">{{ $stat['value'] }}</p>
                <p class="mt-1 text-xs font-medium uppercase tracking-wide text-stone-400">{{ $stat['note'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        {{-- Quick actions (dummy) --}}
        <div class="rounded-2xl border border-brand-100 bg-white p-6 shadow-sm xl:col-span-2">
            <h3 class="font-display text-xl font-bold text-stone-900">Quick actions</h3>
            <p class="mt-1 text-sm text-stone-500">Ye buttons abhi dummy hain. Asal modules banne par ye kaam karenge.</p>

            <div class="mt-5 grid gap-3 sm:grid-cols-3">
                <button type="button" @click="notice = 'Add Product module jald aa raha hai — ye button abhi dummy hai.'" class="rounded-2xl border border-brand-100 bg-cream px-4 py-5 text-left transition hover:border-brand-300 hover:bg-brand-50">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-700 text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    </span>
                    <span class="mt-3 block text-sm font-semibold text-stone-800">Add Product</span>
                    <span class="mt-0.5 block text-xs text-stone-500">Naya product shamil karen</span>
                </button>

                <button type="button" @click="notice = 'Orders module jald aa raha hai — ye button abhi dummy hai.'" class="rounded-2xl border border-brand-100 bg-cream px-4 py-5 text-left transition hover:border-brand-300 hover:bg-brand-50">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-700 text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/></svg>
                    </span>
                    <span class="mt-3 block text-sm font-semibold text-stone-800">View Orders</span>
                    <span class="mt-0.5 block text-xs text-stone-500">Orders ki list dekhen</span>
                </button>

                <button type="button" @click="notice = 'Categories module jald aa raha hai — ye button abhi dummy hai.'" class="rounded-2xl border border-brand-100 bg-cream px-4 py-5 text-left transition hover:border-brand-300 hover:bg-brand-50">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-700 text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607l-9.58-9.581A2.25 2.25 0 009.568 3zM6 6h.008v.008H6V6z"/></svg>
                    </span>
                    <span class="mt-3 block text-sm font-semibold text-stone-800">Categories</span>
                    <span class="mt-0.5 block text-xs text-stone-500">Categories manage karen</span>
                </button>
            </div>

            <div class="mt-6 rounded-2xl border border-dashed border-stone-200 bg-stone-50 px-5 py-6 text-center">
                <p class="text-sm font-medium text-stone-600">Recent activity</p>
                <p class="mx-auto mt-1 max-w-md text-xs leading-relaxed text-stone-400">Abhi koi activity nahi hai. Jab products aur orders ka system banega to naye orders aur updates yahan nazar aayenge.</p>
            </div>
        </div>

        {{-- Shop status --}}
        <div class="rounded-2xl border border-brand-100 bg-white p-6 shadow-sm">
            <h3 class="font-display text-xl font-bold text-stone-900">Shop status</h3>

            <ul class="mt-5 space-y-4 text-sm">
                <li class="flex items-center justify-between gap-3">
                    <span class="text-stone-600">Website</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700"><span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>Online</span>
                </li>
                <li class="flex items-center justify-between gap-3">
                    <span class="text-stone-600">WhatsApp ordering</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700"><span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>Active</span>
                </li>
                <li class="flex items-center justify-between gap-3">
                    <span class="text-stone-600">Products system</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gold-300/30 px-2.5 py-1 text-xs font-semibold text-gold-600">Coming soon</span>
                </li>
                <li class="flex items-center justify-between gap-3">
                    <span class="text-stone-600">Orders system</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gold-300/30 px-2.5 py-1 text-xs font-semibold text-gold-600">Coming soon</span>
                </li>
            </ul>

            <div class="mt-6 border-t border-stone-100 pt-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-stone-400">Signed in as</p>
                <p class="mt-2 text-sm font-semibold text-stone-800">{{ auth()->user()->name }}</p>
                <p class="text-sm text-stone-500">{{ auth()->user()->email }}</p>
                <span class="mt-2 inline-block rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700">Super Admin</span>
            </div>
        </div>
    </div>
</x-admin-layout>
