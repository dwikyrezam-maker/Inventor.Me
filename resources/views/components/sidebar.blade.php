{{-- resources/views/components/sidebar.blade.php --}}
<aside 
    x-data="{ open: true }"
    :class="open ? 'w-64' : 'w-20'"
    class="bg-purple-600 text-white min-h-screen transition-all duration-300 flex flex-col"
>

    {{-- Header + Toggle --}}
    <div class="flex items-center justify-between p-4 border-b border-purple-400">
        <span class="font-bold text-xl" x-show="open">Inventor.Me</span>

        <!-- Toggle Button -->
        <button 
            @click="open = !open"
            class="text-white hover:text-purple-200"
        >
            <i class="material-icons">menu</i>
        </button>
    </div>

    {{-- Menu --}}
    <nav class="mt-4 space-y-1">

        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-4 px-4 py-3 hover:bg-purple-500 transition rounded-lg
                {{ request()->routeIs('admin.dashboard') ? 'bg-purple-500' : '' }}">
            <i class="material-icons">dashboard</i>
            <span x-show="open">Dashboard</span>
        </a>

        @if(auth()->user()->role === 'admin')
            <div class="px-4 pt-4 text-xs text-purple-200 uppercase" x-show="open">Master Data</div>

            <a href="{{ route('admin.items.index') }}"
                class="flex items-center gap-4 px-4 py-3 hover:bg-purple-500 transition rounded-lg
                    {{ request()->routeIs('admin.items.*') ? 'bg-purple-500' : '' }}">
                <i class="material-icons">inventory_2</i>
                <span x-show="open">Barang</span>
            </a>

            <a href="{{ route('admin.categories.index') }}"
                class="flex items-center gap-4 px-4 py-3 hover:bg-purple-500 transition rounded-lg
                    {{ request()->routeIs('admin.categories.*') ? 'bg-purple-500' : '' }}">
                <i class="material-icons">category</i>
                <span x-show="open">Kategori</span>
            </a>

            <a href="{{ route('admin.suppliers.index') }}"
                class="flex items-center gap-4 px-4 py-3 hover:bg-purple-500 transition rounded-lg
                    {{ request()->routeIs('admin.suppliers.*') ? 'bg-purple-500' : '' }}">
                <i class="material-icons">local_shipping</i>
                <span x-show="open">Supplier</span>
            </a>
        @endif

        <div class="px-4 pt-4 text-xs text-purple-200 uppercase" x-show="open">Transaksi</div>

        {{-- gunakan admin.stock_movements resource (kita gabungkan stock_in/stock_out di sini) --}}
        <a href="{{ route('admin.stock_movements.index') }}"
            class="flex items-center gap-4 px-4 py-3 hover:bg-purple-500 transition rounded-lg
                {{ request()->routeIs('admin.stock_movements.*') ? 'bg-purple-500' : '' }}">
            <i class="material-icons">repeat</i>
            <span x-show="open">Stok (Masuk/Keluar)</span>
        </a>

        {{-- Logout --}}
        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button class="flex items-center gap-4 px-4 py-3 hover:bg-red-500 transition rounded-lg w-full text-left">
                <i class="material-icons">logout</i>
                <span x-show="open">Logout</span>
            </button>
        </form>

    </nav>

</aside>
