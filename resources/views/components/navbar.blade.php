<header class="w-full bg-white shadow-sm h-16 flex items-center px-6 justify-between">

    <!-- Breadcrumb / Title -->
    <div class="text-lg font-semibold">
        {{ $title ?? 'Dashboard' }}
    </div>

    <!-- Right section -->
    <div class="flex items-center gap-6">

        <!-- Search -->
        <div class="relative">
            <i class="material-icons absolute left-2 top-2 text-gray-400">search</i>
            <input type="text" placeholder="Search..." 
                   class="border rounded-full pl-10 pr-4 py-1.5 focus:ring-purple-400 focus:outline-none">
        </div>

        <!-- Icons -->
        <i class="material-icons cursor-pointer text-gray-600">notifications</i>
        <i class="material-icons cursor-pointer text-gray-600">settings</i>

        <!-- Profile Dropdown -->
        <div class="flex items-center gap-2 cursor-pointer">
            <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center text-white">
                {{ strtoupper(substr(auth()->user()->name,0,1)) }}
            </div>
            <span>{{ auth()->user()->name }}</span>
        </div>

    </div>
</header>
