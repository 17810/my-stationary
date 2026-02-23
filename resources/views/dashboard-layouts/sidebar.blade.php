<aside id="sidebar" class="fixed left-0 top-0 h-full bg-gradient-to-b from-slate-900 to-slate-800 text-white z-40 w-64 md:w-64">
    <div class="flex flex-col h-full">
        <div class="flex items-center gap-3 px-4 py-4">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <rect x="3" y="3" width="18" height="18" rx="4" fill="white" opacity="0.06"/>
                <path d="M7 12h10M7 8h10M7 16h6" stroke="white" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <a href="{{ route('dashboard') }}" class="font-semibold text-lg leading-none">LaravelShop</a>
        </div>

        <nav class="flex-1 overflow-y-auto mt-2 px-1" aria-label="Sidebar">
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('dashboard') }}" title="Dashboard" class="group flex items-center gap-3 px-3 py-2 rounded-md hover:bg-white/5" data-label="Dashboard">
                        <svg class="w-5 h-5 text-white/90" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M3 13h8V3H3v10zM13 21h8V11h-8v10zM3 21h8v-6H3v6zM13 11h8V3h-8v8z" fill="currentColor"/>
                        </svg>
                        <span class="label">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('Stationary.index') }}" title="Produk" class="group flex items-center gap-3 px-3 py-2 rounded-md hover:bg-white/5" data-label="Produk">
                        <svg class="w-5 h-5 text-white/90" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73L13 2a2 2 0 0 0-2 0L4 6.27A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73L11 22a2 2 0 0 0 2 0l7-3.27A2 2 0 0 0 21 16z" fill="currentColor"/>
                        </svg>
                        <span class="label">Produk</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('categories.index') }}" title="Kategori" class="group flex items-center gap-3 px-3 py-2 rounded-md hover:bg-white/5" data-label="Kategori">
                        <svg class="w-5 h-5 text-white/90" viewBox="0 0 24 24" fill="none">
                            <path d="M3 3h18v4H3V3zm2 8h14v10H5V11z" fill="currentColor"/>
                        </svg>
                        <span class="label">Kategori</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('customers.index') }}" title="Pelanggan" class="group flex items-center gap-3 px-3 py-2 rounded-md hover:bg-white/5" data-label="Pelanggan">
                        <svg class="w-5 h-5 text-white/90" viewBox="0 0 24 24" fill="none">
                            <path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 20a8 8 0 0 1 16 0H4z" fill="currentColor"/>
                        </svg>
                        <span class="label">Pelanggan</span>
                    </a>
                </li>

                <li>
                    <a href="#" title="Laporan" class="group flex items-center gap-3 px-3 py-2 rounded-md hover:bg-white/5" data-label="Laporan">
                        <svg class="w-5 h-5 text-white/90" viewBox="0 0 24 24" fill="none">
                            <path d="M3 13h2v-2H3v2zm4 0h2v-4H7v4zm4 0h2V7h-2v6zm4 0h2v-8h-2v8z" fill="currentColor"/>
                        </svg>
                        <span class="label">Laporan</span>
                    </a>
                </li>

                <li class="mt-2 border-t border-white/5 pt-3">
                    <a href="#" title="Pengaturan" class="group flex items-center gap-3 px-3 py-2 rounded-md hover:bg-white/5" data-label="Pengaturan">
                        <svg class="w-5 h-5 text-white/90" viewBox="0 0 24 24" fill="none">
                            <path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z" fill="currentColor"/>
                        </svg>
                        <span class="label">Pengaturan</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="px-4 py-3 border-t border-white/5 text-xs text-white/70">
            Versi 1.0
        </div>
    </div>
</aside>