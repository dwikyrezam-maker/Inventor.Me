<header class="bg-purple-700 text-white shadow-lg">
    <div class="px-6 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-4">
            <h2 class="text-xl font-semibold">Inventor.Me – Kasir</h2>
        </div>
        <div class="flex items-center space-x-6">
            <span class="text-purple-200">Selamat datang, {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-purple-200 hover:text-white transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>