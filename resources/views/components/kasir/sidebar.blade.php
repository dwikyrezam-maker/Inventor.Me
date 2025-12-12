<aside class="w-64 bg-purple-800 text-white flex flex-col">
    <div class="p-6 text-center border-b border-purple-700">
        <h2 class="text-2xl font-bold">Inventor.Me</h2>
        <p class="text-purple-200 text-sm">Kasir</p>
    </div>

    <nav class="flex-1 p-4">
        <ul class="space-y-2">
            <li>
                <a href="/kasir/dashboard" class="flex items-center space-x-3 p-3 rounded-lg bg-purple-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="/kasir/transaksi" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-purple-700 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>Transaksi Baru</span>
                </a>
            </li>
            <li>
                <a href="/kasir/stok" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-purple-700 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m11-8v1m-9-1v1"/></svg>
                    <span>Lihat Stok</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="p-4 border-t border-purple-700">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left p-3 rounded-lg hover:bg-purple-700 transition flex items-center space-x-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7"/></svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>