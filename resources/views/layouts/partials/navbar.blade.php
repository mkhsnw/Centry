<header
    class="sticky top-0 z-30 flex h-16 w-full items-center justify-between border-b border-slate-200 bg-white/80 px-6 backdrop-blur transition-all">
    <button class="block md:hidden text-slate-500">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>

    <div class="hidden md:block w-96">
        <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input type="text"
                class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2 pl-10 pr-4 text-sm focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500"
                placeholder="Cari invoice atau produk...">
        </div>
    </div>

    <div class="flex items-center gap-4">
        <button class="relative text-slate-500 hover:text-slate-700">
            <div class="absolute right-0 top-0 h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></div>
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
        </button>

        <div class="flex items-center gap-3 cursor-pointer">
            <div class="text-right hidden md:block">
                <p class="text-sm font-semibold text-slate-700">Admin Utama</p>
                <p class="text-xs text-slate-500">Super Administrator</p>
            </div>
            <img class="h-10 w-10 rounded-full border border-slate-200 bg-slate-100 object-cover"
                src="https://ui-avatars.com/api/?name=Admin+Utama&background=3b82f6&color=fff" alt="Admin Profile">
        </div>
    </div>
</header>
