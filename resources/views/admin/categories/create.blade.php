<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Category
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">

        <div class="bg-white p-6 shadow rounded">

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block font-semibold mb-2">Category Name</label>
                    <input type="text" name="name"
                           class="w-full border rounded p-2"
                           required>
                </div>

                <button class="px-4 py-2 bg-blue-600 text-white rounded">
                    Save
                </button>

                <a href="{{ route('categories.index') }}" class="ml-2 text-gray-600">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</x-app-layout>
