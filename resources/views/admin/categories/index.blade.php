<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Categories
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                <div class="flex justify-between mb-4">
                    <h3 class="text-lg font-semibold">Daftar Categories</h3>
                    <a href="{{ route('admin.categories.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded">
                        + Tambah Category
                    </a>
                </div>

                <table class="w-full table-auto border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-4 py-2 w-20">No</th>
                            <th class="border px-4 py-2">Nama Category</th>
                            <th class="border px-4 py-2 w-40">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $index => $row)
                            <tr>
                                <td class="border px-4 py-2 text-center">
                                    {{ $index + 1 }}
                                </td>

                                <td class="border px-4 py-2">
                                    {{ $row->name }}
                                </td>

                                <td class="border px-4 py-2 text-center">

                                    {{-- Edit --}}
                                    <a href="{{ route('categories.edit', $row->id) }}"
                                       class="px-3 py-1 bg-yellow-500 text-white rounded">
                                        Edit
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('categories.destroy', $row->id) }}"
                                          method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button onclick="return confirm('Hapus category?')"
                                                class="px-3 py-1 bg-red-600 text-white rounded">
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3"
                                    class="text-center p-4 text-gray-500">
                                    Tidak ada data category
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>

        </div>
    </div>

</x-app-layout>
