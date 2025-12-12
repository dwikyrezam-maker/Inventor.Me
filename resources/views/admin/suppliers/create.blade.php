<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Supplier
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">

        <div class="bg-white p-6 shadow rounded">

            <form action="{{ route('suppliers.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block font-semibold mb-2">Supplier Name</label>
                    <input type="text" name="name"
                           class="w-full border rounded p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2">Address</label>
                    <textarea name="address" class="w-full border rounded p-2" required></textarea>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2">Phone</label>
                    <input type="text" name="phone"
                           class="w-full border rounded p-2" required>
                </div>

                <button class="px-4 py-2 bg-blue-600 text-white rounded">
                    Save
                </button>

                <a href="{{ route('suppliers.index') }}" class="ml-2 text-gray-600">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</x-app-layout>
