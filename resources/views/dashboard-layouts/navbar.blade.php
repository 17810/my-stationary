<header class="bg-white border-b border-gray-200 h-14 flex items-center px-4 gap-4 sticky top-0 z-30">
    <div class="flex-1">
        <input type="search" placeholder="Cari produk, order, pelanggan..." class="w-full max-w-xl px-3 py-2 rounded-md border border-gray-200 focus:ring focus:border-blue-300" />
    </div>
           <button>
                <a href="{{ route('orders.index') }}" 
            class="relative p-2 rounded-md hover:bg-gray-100"
            title="Order">
                    orders
                    <span class="absolute -top-1 -right-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full">
                        {{ auth()->user()->orders->where('status', 'pending')->count() }}
                    </span>
                        </a>
                        </button>


    <div class="flex items-center gap-3">
        <button class="p-2 rounded-md hover:bg-gray-100" title="Notifikasi" aria-label="Notifikasi">
            <svg class="w-5 h-5 text-gray-600" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M15 17H9v-6a3 3 0 0 1 6 0v6zM18 17v-6a6 6 0 1 0-12 0v6l-2 2h16l-2-2z" fill="currentColor"/>
            </svg>
        </button>

        <!-- User dropdown -->
        <div class="relative" id="userDropdownContainer">
            <button id="userDropdownBtn" class="flex items-center gap-2 px-3 py-1.5 rounded-md hover:bg-gray-100 focus:outline-none focus:ring" aria-expanded="false" aria-haspopup="true">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-600 text-white font-semibold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A',0,1)) }}
                </span>
                <span class="hidden sm:inline text-sm text-gray-700">{{ auth()->user()->name ?? 'Admin' }}</span>
                <svg class="w-4 h-4 text-gray-500" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M6 8l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <!-- Dropdown menu (hidden by default) -->
            <div id="userDropdownMenu" class="hidden origin-top-right absolute right-0 mt-2 w-44 rounded-md shadow-lg bg-white ring-1 ring-black/5 py-1 z-40">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Logout</button>
                </form>
            </div>
        </div>
    </div>
</header>