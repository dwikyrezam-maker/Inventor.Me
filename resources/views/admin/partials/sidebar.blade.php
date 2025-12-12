<aside class="w-64 bg-purple-700 text-white p-5 space-y-4">
    <h2 class="text-xl font-bold mb-4">Inventor.Me</h2>

    <nav class="space-y-2">

        <a href="{{ route('admin.dashboard') }}" class="block py-2 px-3 rounded hover:bg-purple-600">
            Dashboard
        </a>

        <div class="text-sm uppercase mt-4 opacity-75">Master Data</div>

        <a href="{{ route('admin.items.index') }}" class="block py-2 px-3 rounded hover:bg-purple-600">
            Barang
        </a>

        <a href="{{ route('admin.categories.index') }}" class="block py-2 px-3 rounded hover:bg-purple-600">
            Kategori
        </a>

        <a href="{{ route('admin.suppliers.index') }}" class="block py-2 px-3 rounded hover:bg-purple-600">
            Supplier
        </a>

        <div class="text-sm uppercase mt-4 opacity-75">Transaksi</div>

        <a href="{{ route('admin.stock_movements.index') }}" class="block py-2 px-3 rounded hover:bg-purple-600">
            Stok (Masuk/Keluar)
        </a>

        <a href="{{ route('logout') }}" class="block py-2 px-3 rounded hover:bg-purple-600"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Logout
        </a>

        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
            @csrf
        </form>

    </nav>
</aside>
